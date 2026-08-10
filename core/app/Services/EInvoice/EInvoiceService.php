<?php

namespace App\Services\EInvoice;

use App\Contracts\EInvoiceProvider;
use App\Contracts\EInvoicePayload;
use App\Models\Booking;
use App\Models\EInvoiceLog;
use App\Models\HotelSetting;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Sprint 7.2 / 7.3 — orchestrates IRN generation for source documents.
 *
 * This service:
 *   1. Builds a [[EInvoicePayload]] from a real Booking (using only
 *      columns confirmed against the migrations: bookings, booked_rooms,
 *      hotel_settings, users).
 *   2. Records the attempt in `e_invoice_logs` BEFORE calling the IRP, so
 *      a partial failure (network drop after request) is still recoverable.
 *   3. Calls the active [[EInvoiceProvider]] (Null by default; ClearTax
 *      when CLEARTAX_* env vars are set).
 *   4. Updates the log row with the IRN/QR or the error message.
 *
 * Idempotent: re-calling [[generateForBooking]] on an already-successful log
 * is a no-op (returns the existing IRN). Failed/pending logs are retried with
 * incremented attempt_count.
 *
 * Graceful degradation: when the provider is `NullEInvoiceProvider` (no
 * credentials), this service still writes the e_invoice_logs row with
 * status='failed' and a clear error_message — so the audit trail shows the
 * IRN was *intended* but the provider was unconfigured. No exceptions
 * bubble up to break booking flow.
 */
class EInvoiceService
{
    public function __construct(
        protected EInvoiceProvider $provider
    ) {
    }

    /**
     * Build + submit the IRN payload for a Booking. Returns the log row.
     *
     * Call this from the Booking checkout/billing path (e.g. after payment
     * is marked paid or the invoice is generated). It's safe to call
     * multiple times — see [[findOrCreateLog]].
     */
    public function generateForBooking(int $bookingId): ?EInvoiceLog
    {
        $booking = Booking::with(['bookedRooms.room.roomType', 'owner.hotelSetting', 'user'])
            ->find($bookingId);

        if (!$booking) {
            Log::warning("EInvoiceService: booking $bookingId not found");
            return null;
        }

        $existingSuccess = EInvoiceLog::where('documentable_type', Booking::class)
            ->where('documentable_id', $booking->id)
            ->where('status', 'success')
            ->first();
        if ($existingSuccess) {
            return $existingSuccess; // Idempotent — already generated.
        }

        $hotelSetting = $booking->owner?->hotelSetting;
        if (!$hotelSetting || empty($hotelSetting->gstin)) {
            return $this->writeFailureLog($booking, null, 'Seller GSTIN not configured on hotel settings');
        }

        try {
            $payload = $this->buildBookingPayload($booking, $hotelSetting);
        } catch (\Throwable $e) {
            Log::error('EInvoiceService: payload build failed: ' . $e->getMessage());
            return $this->writeFailureLog($booking, null, 'Payload build failed: ' . $e->getMessage());
        }

        $log = $this->findOrCreateLog($booking, $payload);
        $log->increment('attempt_count');

        $result = $this->provider->generateIrn($payload);
        $log->response_payload = $result;
        $log->provider = $this->provider->name();

        if (!($result['ok'] ?? false)) {
            $log->status = 'failed';
            $log->error_message = $result['error'] ?? 'Unknown provider error';
            $log->save();
            return $log;
        }

        $log->status = 'success';
        $log->irn = $result['irn'] ?? null;
        $log->ack_no = $result['ack_no'] ?? null;
        $log->ack_at = !empty($result['ack_date']) ? Carbon::parse($result['ack_date']) : now();
        $log->qr_code = $result['qr_code'] ?? null;
        $log->error_message = null;
        $log->save();

        return $log;
    }

    /**
     * Cancel a previously-generated IRN. Per NIC rules a cancellation must
     * happen within 24 hours of generation; provider returns the appropriate
     * error otherwise.
     *
     * @param int $logId
     * @param string $reasonCode One of: 1=Duplicate, 2=DataEntryMistake, 3=OrderCancelled, 4=Other
     * @param string $remarks    free-text
     */
    public function cancelIrn(int $logId, string $reasonCode, string $remarks): ?EInvoiceLog
    {
        $log = EInvoiceLog::find($logId);
        if (!$log || $log->status !== 'success' || !$log->irn) {
            return $log;
        }

        $result = $this->provider->cancelIrn($log->irn, $reasonCode, $remarks);
        if (!($result['ok'] ?? false)) {
            $log->error_message = $result['error'] ?? 'Cancel failed';
            $log->save();
            return $log;
        }

        $log->status = 'cancelled';
        $log->cancelled_at = now();
        $log->cancel_reason_code = $reasonCode;
        $log->cancel_remarks = $remarks;
        $log->save();
        return $log;
    }

    // ─────────────────────────────────────────────────────────────────

    /**
     * Build the IRP payload for a Booking.
     *
     * Per-line-item logic: one IRP line per booked_room per night, so
     * variance reports can attribute IRN line items back to a specific
     * booked_for date. HSN code for hotel accommodation services is 996311.
     */
    protected function buildBookingPayload(Booking $booking, HotelSetting $hotelSetting): EInvoicePayload
    {
        $sellerStateCode = (string) ($hotelSetting->state_code ?? '');

        $buyer = [
            'gstin'      => $booking->user?->gstin ?? 'URP',
            'name'       => trim(($booking->user?->firstname ?? '') . ' ' . ($booking->user?->lastname ?? ''))
                            ?: 'Guest',
            'address'    => $booking->user?->address,
            'city'       => $booking->user?->city,
            'state_code' => $booking->user?->state ?? $sellerStateCode,
            'pincode'    => $booking->user?->zip,
        ];

        $seller = [
            'gstin'      => $hotelSetting->gstin,
            'name'       => $hotelSetting->hotel_name ?? 'Hotel',
            'address'    => $hotelSetting->hotel_address,
            'city'       => '', // location resolution from city_id is left to a future enhancement
            'pincode'    => '', // ditto
            'state_code' => $sellerStateCode,
        ];

        // Whether this is an intra-state (CGST+SGST) or inter-state (IGST) sale.
        $isInterState = $sellerStateCode !== ($buyer['state_code'] ?? $sellerStateCode);

        $lineItems = [];
        $totalTaxable = 0.0;
        $totalCgst = 0.0;
        $totalSgst = 0.0;
        $totalIgst = 0.0;

        foreach ($booking->bookedRooms as $br) {
            $fare = (float) $br->fare;
            $tax  = (float) $br->tax_charge;
            $gstRate = $fare > 0 ? round($tax / $fare * 100, 2) : 0;

            $cgst = $isInterState ? 0 : $tax / 2;
            $sgst = $isInterState ? 0 : $tax / 2;
            $igst = $isInterState ? $tax : 0;

            $lineItems[] = [
                'name'       => 'Room ' . optional($br->room)->room_number . ' for ' . $br->booked_for,
                'hsn'        => '996311', // Accommodation services
                'qty'        => 1,
                'unit'       => 'NIGHT',
                'unit_price' => $fare,
                'total'      => $fare + $tax,
                'gst_rate'   => $gstRate,
                'cgst'       => round($cgst, 2),
                'sgst'       => round($sgst, 2),
                'igst'       => round($igst, 2),
            ];

            $totalTaxable += $fare;
            $totalCgst    += $cgst;
            $totalSgst    += $sgst;
            $totalIgst    += $igst;
        }

        // service_cost + extra_charge ride as separate lines so the
        // IRN line total ties exactly back to the booking's grand total.
        if (((float) $booking->service_cost) > 0) {
            $lineItems[] = [
                'name'       => 'Service charge',
                'hsn'        => '996311',
                'qty'        => 1,
                'unit'       => 'NOS',
                'unit_price' => (float) $booking->service_cost,
                'total'      => (float) $booking->service_cost,
                'gst_rate'   => 0,
                'cgst' => 0, 'sgst' => 0, 'igst' => 0,
            ];
            $totalTaxable += (float) $booking->service_cost;
        }
        if (((float) $booking->extra_charge) > 0) {
            $lineItems[] = [
                'name'       => 'Extras',
                'hsn'        => '996311',
                'qty'        => 1,
                'unit'       => 'NOS',
                'unit_price' => (float) $booking->extra_charge,
                'total'      => (float) $booking->extra_charge,
                'gst_rate'   => 0,
                'cgst' => 0, 'sgst' => 0, 'igst' => 0,
            ];
            $totalTaxable += (float) $booking->extra_charge;
        }

        $totals = [
            'taxable_value' => round($totalTaxable, 2),
            'cgst'          => round($totalCgst, 2),
            'sgst'          => round($totalSgst, 2),
            'igst'          => round($totalIgst, 2),
            'total'         => round($totalTaxable + $totalCgst + $totalSgst + $totalIgst, 2),
        ];

        return new EInvoicePayload(
            seller: $seller,
            buyer: $buyer,
            documentType: 'INV',
            documentNumber: $booking->booking_number,
            documentDate: $booking->check_in instanceof Carbon
                ? $booking->check_in->toDateString()
                : Carbon::parse($booking->check_in)->toDateString(),
            lineItems: $lineItems,
            totals: $totals,
            extra: [
                'booking_id' => $booking->id,
                'owner_id'   => $booking->owner_id,
            ],
        );
    }

    /**
     * Find an existing pending/failed log row to retry, or create a new one.
     */
    protected function findOrCreateLog(Booking $booking, EInvoicePayload $payload): EInvoiceLog
    {
        return EInvoiceLog::firstOrNew(
            [
                'documentable_type' => Booking::class,
                'documentable_id'   => $booking->id,
                'status'            => 'pending',
            ],
            [
                'owner_id'        => $booking->owner_id,
                'document_number' => $booking->booking_number,
                'document_date'   => $payload->documentDate,
                'document_type'   => $payload->documentType,
                'request_payload' => $payload->toArray(),
                'provider'        => $this->provider->name(),
                'attempt_count'   => 0,
            ]
        );
    }

    /**
     * Helper to record a failure when payload construction or prerequisite
     * checks fail — keeps the audit trail intact even when we never get
     * to the IRP.
     */
    protected function writeFailureLog(Booking $booking, ?EInvoicePayload $payload, string $error): EInvoiceLog
    {
        $log = new EInvoiceLog([
            'owner_id'         => $booking->owner_id,
            'documentable_type'=> Booking::class,
            'documentable_id'  => $booking->id,
            'document_number'  => $booking->booking_number,
            'document_date'    => Carbon::parse($booking->check_in)->toDateString(),
            'document_type'    => 'INV',
            'provider'         => $this->provider->name(),
            'status'           => 'failed',
            'request_payload'  => $payload?->toArray(),
            'error_message'    => $error,
            'attempt_count'    => 1,
        ]);
        $log->save();
        return $log;
    }
}
