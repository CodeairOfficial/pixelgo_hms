<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\EInvoiceLog;
use App\Services\EInvoice\EInvoiceService;
use Illuminate\Http\Request;

/**
 * Sprint 7.3 — vendor-facing e-invoice management.
 *
 * Endpoints (mounted under `/api/owner/e-invoice`):
 *   GET  /e-invoice                          — list logs for this vendor
 *   GET  /e-invoice/booking/{id}             — list logs for one booking
 *   POST /e-invoice/booking/{id}/generate    — generate / retry the IRN
 *   POST /e-invoice/{logId}/cancel           — cancel a successful IRN
 *
 * Authorization: every endpoint filters by `owner_id = getOwnerParentId()`
 * so child-staff users only see their own vendor's IRNs.
 */
class EInvoiceController extends Controller
{
    public function __construct(
        protected EInvoiceService $service,
    ) {
    }

    public function index(Request $request)
    {
        $ownerId = (int) (getOwnerParentId() ?? auth()->user()->id);
        $query = EInvoiceLog::where('owner_id', $ownerId);
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        $logs = $query->orderByDesc('created_at')->paginate(getPaginate());
        return responseSuccess('success', ['E-invoice logs fetched'], ['logs' => $logs]);
    }

    public function forBooking($bookingId)
    {
        $ownerId = (int) (getOwnerParentId() ?? auth()->user()->id);
        $booking = Booking::where('owner_id', $ownerId)->find($bookingId);
        if (!$booking) {
            return responseError('validation_error', ['Booking not found.']);
        }
        $logs = EInvoiceLog::where('owner_id', $ownerId)
            ->where('documentable_type', Booking::class)
            ->where('documentable_id', $booking->id)
            ->orderByDesc('created_at')
            ->get();
        return responseSuccess('success', ['Logs fetched'], [
            'logs'    => $logs,
            'booking' => ['id' => $booking->id, 'booking_number' => $booking->booking_number],
        ]);
    }

    public function generate($bookingId)
    {
        $ownerId = (int) (getOwnerParentId() ?? auth()->user()->id);
        $booking = Booking::where('owner_id', $ownerId)->find($bookingId);
        if (!$booking) {
            return responseError('validation_error', ['Booking not found.']);
        }
        $log = $this->service->generateForBooking($booking->id);
        if (!$log) {
            return responseError('validation_error', ['Could not generate e-invoice for this booking.']);
        }
        return responseSuccess('success', [
            $log->status === 'success'
                ? 'IRN generated successfully.'
                : 'E-invoice attempt recorded as ' . $log->status . '.'
        ], ['log' => $log]);
    }

    public function cancel(Request $request, $logId)
    {
        $request->validate([
            // Per NIC: 1=Duplicate, 2=DataEntryMistake, 3=OrderCancelled, 4=Other
            'reason_code' => 'required|in:1,2,3,4',
            'remarks'     => 'required|string|max:191',
        ]);
        $ownerId = (int) (getOwnerParentId() ?? auth()->user()->id);
        $log = EInvoiceLog::where('owner_id', $ownerId)->find($logId);
        if (!$log) {
            return responseError('validation_error', ['Log not found.']);
        }
        $log = $this->service->cancelIrn($log->id, (string) $request->reason_code, $request->remarks);
        return responseSuccess('success', ['Cancel request processed.'], ['log' => $log]);
    }
}
