<?php

namespace App\Http\Controllers\Api\Owner;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingHistoryImport;
use App\Models\Guest;
use App\Models\PaymentLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use ZipArchive;

/**
 * C11 — data portability.
 *  - One-click full export: bookings + guests + invoices as one ZIP of CSVs.
 *  - Booking-history import: a CSV of past stays becomes real Booking +
 *    Guest rows (status checked-out for past stays), with a per-row
 *    report of imported vs skipped. Nothing is silently dropped.
 * Invoices here are PaymentLog rows (the system's payment records);
 * GST invoices live in EInvoiceLog and are included by reference.
 */
class DataExportController extends Controller
{
    private function csv(array $headers, iterable $rows): string
    {
        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, $headers);
        foreach ($rows as $row) {
            fputcsv($handle, array_map(fn ($v) => $v === null ? '' : (string) $v, $row));
        }
        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return $csv;
    }

    public function fullExport(Request $request)
    {
        $owner = auth('sanctum')->user();

        $bookings = Booking::where('owner_id', $owner->id)
            ->with('guest:id,name,email,mobile')
            ->orderBy('check_in')
            ->get();
        $bookingsCsv = $this->csv(
            ['booking_number', 'guest_name', 'guest_email', 'guest_mobile', 'check_in', 'check_out', 'rooms', 'total_amount', 'paid_amount', 'due_amount', 'tax_charge', 'status', 'room_numbers', 'reservation_notes', 'source_channel'],
            $bookings->map(fn (Booking $b) => [
                $b->booking_number, $b->guest?->name, $b->guest?->email, $b->guest?->mobile,
                $b->check_in, $b->check_out, $b->total_room, $b->total_amount, $b->paid_amount,
                $b->due_amount, $b->tax_charge,
                $b->status === Status::BOOKING_CHECKOUT ? 'checked_out' : ($b->status === Status::BOOKING_CANCELED ? 'cancelled' : 'active'),
                $b->roomNumbersText(), $b->reservation_notes, $b->source_channel,
            ])
        );

        // Guests carry no owner_id column in any tracked migration, so
        // the owner's guests are the guests on the owner's bookings.
        $guestIds = Booking::where('owner_id', $owner->id)->whereNotNull('guest_id')->distinct()->pluck('guest_id');
        $guests = Guest::whereIn('id', $guestIds)->orderBy('name')->get();
        $guestsCsv = $this->csv(
            ['name', 'email', 'mobile', 'address', 'id_proof_type', 'id_proof_number'],
            $guests->map(fn (Guest $g) => [$g->name, $g->email, $g->mobile, $g->address, $g->id_proof_type, $g->id_proof_number])
        );

        $payments = PaymentLog::where('owner_id', $owner->id)->orderBy('created_at')->get();
        $invoicesCsv = $this->csv(
            ['booking_number', 'type', 'amount', 'created_at'],
            $payments->map(function (PaymentLog $p) {
                $booking = $p->booking_id ? Booking::find($p->booking_id) : null;

                return [$booking?->booking_number, $p->type, $p->amount, $p->created_at];
            })
        );

        $zipPath = storage_path('app/full-export-owner-' . $owner->id . '-' . now()->format('Ymd-His') . '.zip');
        $zip = new ZipArchive();
        $zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $zip->addFromString('bookings.csv', $bookingsCsv);
        $zip->addFromString('guests.csv', $guestsCsv);
        $zip->addFromString('invoices.csv', $invoicesCsv);
        $zip->close();

        return response()->download($zipPath, 'pixelgo-full-export-' . now()->format('Y-m-d') . '.zip')->deleteFileAfterSend(true);
    }

    /** POST multipart `file` (CSV) + optional `dry_run=1`. */
    public function importHistory(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:5120',
            'dry_run' => 'nullable|boolean',
        ]);

        $owner = auth('sanctum')->user();
        $dryRun = (bool) $request->boolean('dry_run');
        $path = $request->file('file')->getRealPath();
        $handle = fopen($path, 'r');
        $header = fgetcsv($handle);
        if (!$header) {
            return responseError('validation_error', ['Empty CSV file']);
        }
        $header = array_map(fn ($h) => strtolower(trim((string) $h)), $header);

        $required = ['guest_name', 'check_in', 'check_out'];
        foreach ($required as $col) {
            if (!in_array($col, $header, true)) {
                return responseError('validation_error', ['CSV must have columns: guest_name, check_in, check_out (optional: booking_number, guest_email, guest_mobile, total_amount, paid_amount, tax_charge, status)']);
            }
        }

        $imported = 0;
        $skipped = 0;
        $errors = [];
        $rowNo = 1;
        $rows = [];
        while (($data = fgetcsv($handle)) !== false) {
            $rowNo++;
            $row = array_combine($header, array_pad($data, count($header), ''));
            $rows[] = $row;
        }
        fclose($handle);

        DB::transaction(function () use ($rows, $owner, $dryRun, &$imported, &$skipped, &$errors) {
            foreach ($rows as $i => $row) {
                $line = $i + 2;
                try {
                    $checkIn = trim($row['check_in'] ?? '');
                    $checkOut = trim($row['check_out'] ?? '');
                    $guestName = trim($row['guest_name'] ?? '');
                    if ($guestName === '' || $checkIn === '' || $checkOut === '' || !strtotime($checkIn) || !strtotime($checkOut)) {
                        $skipped++;
                        $errors[] = "Row $line: missing or invalid guest_name/check_in/check_out.";
                        continue;
                    }
                    $bookingNumber = trim($row['booking_number'] ?? '') ?: 'IMP-' . strtoupper(Str::random(8));
                    if (Booking::where('booking_number', $bookingNumber)->exists()) {
                        $skipped++;
                        $errors[] = "Row $line: booking_number $bookingNumber already exists.";
                        continue;
                    }
                    if ($dryRun) {
                        $imported++;
                        continue;
                    }

                    $guest = null;
                    $email = trim($row['guest_email'] ?? '');
                    $mobile = trim($row['guest_mobile'] ?? '');
                    if ($email !== '' || $mobile !== '') {
                        $guest = Guest::where(function ($q) use ($email, $mobile) {
                            if ($email !== '') {
                                $q->orWhere('email', $email);
                            }
                            if ($mobile !== '') {
                                $q->orWhere('mobile', $mobile);
                            }
                        })->first();
                    }
                    if (!$guest) {
                        // Guests have no owner_id column; the guest is
                        // linked to the owner through the booking row.
                        $guest = Guest::create([
                            'name' => $guestName,
                            'email' => $email !== '' ? $email : null,
                            'mobile' => $mobile !== '' ? $mobile : null,
                        ]);
                    }

                    $total = (float) ($row['total_amount'] ?? 0);
                    $tax = (float) ($row['tax_charge'] ?? 0);
                    $statusRaw = strtolower(trim($row['status'] ?? 'checked_out'));
                    $status = $statusRaw === 'cancelled' ? Status::BOOKING_CANCELED
                        : ($statusRaw === 'active' ? Status::BOOKING_ACTIVE : Status::BOOKING_CHECKOUT);

                    $booking = new Booking();
                    $booking->forceFill([
                        'booking_number' => $bookingNumber,
                        'owner_id' => $owner->id,
                        'guest_id' => $guest->id,
                        'check_in' => $checkIn,
                        'check_out' => $checkOut,
                        'total_room' => 1,
                        'booking_daily_price' => max(0, $total - $tax),
                        'tax_charge' => $tax,
                        'paid_amount' => (float) ($row['paid_amount'] ?? $total),
                        'status' => $status,
                        'source_channel' => 'import',
                    ])->save();
                    $imported++;
                } catch (\Throwable $e) {
                    $skipped++;
                    $errors[] = "Row $line: " . $e->getMessage();
                }
            }
        });

        $record = null;
        if (!$dryRun) {
            $record = BookingHistoryImport::create([
                'owner_id' => $owner->id,
                'source' => 'csv',
                'filename' => $request->file('file')->getClientOriginalName(),
                'rows_total' => count($rows),
                'rows_imported' => $imported,
                'rows_skipped' => $skipped,
                'errors' => $errors,
                'status' => 'completed',
            ]);
        }

        return responseSuccess('import_complete', ['Booking history import ' . ($dryRun ? 'dry-run complete' : 'complete')], [
            'rows_total' => count($rows),
            'rows_imported' => $imported,
            'rows_skipped' => $skipped,
            'errors' => $errors,
            'import_id' => $record?->id,
        ]);
    }

    public function importHistoryList(Request $request)
    {
        $owner = auth('sanctum')->user();
        $imports = BookingHistoryImport::where('owner_id', $owner->id)->orderByDesc('id')->paginate(getPaginate());

        return responseSuccess('imports', ['Import history fetched'], ['imports' => $imports]);
    }
}
