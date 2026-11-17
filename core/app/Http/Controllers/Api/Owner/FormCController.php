<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\GuestFrroCompliance;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use PDF;

/**
 * C9 — Form C submission half. Capture already exists (the guest website
 * writes GuestFrroCompliance rows); this controller adds:
 *  - 12h / 24h countdowns from actual check-in (FRRO requires Form C
 *    within 24 hours of a foreigner's arrival; 12h is the internal
 *    early-warning deadline),
 *  - FRRO CSV export for upload to the FRRO portal,
 *  - a pre-filled Form C PDF per guest.
 *
 * Honest limit: India has no public FRRO submission API that PixelGo
 * can call. "Submitted" here means the hotel uploaded the export to
 * the FRRO portal (indianfrro.gov.in) and marked the record submitted
 * with the reference; the export file is the submission artefact.
 */
class FormCController extends Controller
{
    /** Deadlines are derived from the real check-in, never invented. */
    private function deadlines(GuestFrroCompliance $row): array
    {
        $booking = $row->booking;
        $base = $booking?->checked_in_at
            ? Carbon::parse($booking->checked_in_at)
            : ($booking ? Carbon::parse($booking->check_in)->startOfDay() : now());
        $deadline12 = $base->copy()->addHours(12);
        $deadline24 = $base->copy()->addHours(24);

        return [$base, $deadline12, $deadline24];
    }

    private function countdowns(GuestFrroCompliance $row): array
    {
        [$base, $d12, $d24] = $this->deadlines($row);
        $now = now();
        $seconds12 = $d12->diffInSeconds($now, false);
        $seconds24 = $d24->diffInSeconds($now, false);

        if (($row->submission_status ?? 'captured') === 'submitted') {
            $state = 'submitted';
        } elseif ($now->greaterThan($d24)) {
            $state = 'overdue_24h';
        } elseif ($now->greaterThan($d12)) {
            $state = 'overdue_12h';
        } else {
            $state = 'on_time';
        }

        return [
            'checked_in_at' => $base->toIso8601String(),
            'deadline_12h_at' => $d12->toIso8601String(),
            'deadline_24h_at' => $d24->toIso8601String(),
            'seconds_to_12h' => $seconds12,
            'seconds_to_24h' => $seconds24,
            'state' => $state,
        ];
    }

    private function withCountdowns($rows)
    {
        return $rows->map(function (GuestFrroCompliance $row) {
            $data = $row->toArray();
            $data['countdowns'] = $this->countdowns($row);
            $data['room_numbers'] = $row->booking ? $row->booking->roomNumbersText() : '';

            return $data;
        });
    }

    public function index(Request $request)
    {
        $ownerId = (int) (auth('sanctum')->user()->id ?? getOwnerParentId());
        $query = GuestFrroCompliance::whereHas('booking', fn ($q) => $q->where('owner_id', $ownerId))
            ->with('booking:id,booking_number,check_in,check_out,checked_in_at')
            ->orderByDesc('id');

        if ($request->filled('state') && $request->state === 'pending') {
            $query->where(function ($q) {
                $q->whereNull('submission_status')->orWhere('submission_status', '!=', 'submitted');
            });
        }

        $rows = $query->paginate(getPaginate());
        $rows->setCollection($this->withCountdowns($rows->getCollection()));

        return responseSuccess('form_c_list', ['Form C records fetched'], ['records' => $rows]);
    }

    public function show($id)
    {
        $ownerId = (int) (auth('sanctum')->user()->id ?? getOwnerParentId());
        $row = GuestFrroCompliance::whereHas('booking', fn ($q) => $q->where('owner_id', $ownerId))
            ->with('booking')
            ->findOrFail($id);

        $data = $row->toArray();
        $data['countdowns'] = $this->countdowns($row);
        $data['room_numbers'] = $row->booking ? $row->booking->roomNumbersText() : '';

        return responseSuccess('form_c_detail', ['Form C record fetched'], ['record' => $data]);
    }

    /** Mark a record submitted to FRRO (after the hotel uploads the export). */
    public function submit(Request $request, $id)
    {
        $request->validate(['frro_reference' => 'nullable|string|max:100']);
        $ownerId = (int) (auth('sanctum')->user()->id ?? getOwnerParentId());
        $row = GuestFrroCompliance::whereHas('booking', fn ($q) => $q->where('owner_id', $ownerId))->findOrFail($id);

        [$base, $d12, $d24] = $this->deadlines($row);
        $row->submission_status = 'submitted';
        $row->submitted_at = now();
        if (Schema::hasColumn('guest_frro_compliances', 'deadline_12h_at')) {
            $row->deadline_12h_at = $d12;
            $row->deadline_24h_at = $d24;
        }
        if (Schema::hasColumn('guest_frro_compliances', 'status')) {
            $row->status = 'submitted';
        }
        $row->save();

        return responseSuccess('success', ['Form C marked as submitted to FRRO'], ['record' => $row->fresh()]);
    }

    /** FRRO CSV export — the file the hotel uploads to the FRRO portal. */
    public function export(Request $request)
    {
        $ownerId = (int) (auth('sanctum')->user()->id ?? getOwnerParentId());
        $from = $request->input('from', now()->subDays(30)->toDateString());
        $to = $request->input('to', now()->toDateString());

        $rows = GuestFrroCompliance::whereHas('booking', function ($q) use ($ownerId, $from, $to) {
            $q->where('owner_id', $ownerId)->whereDate('check_in', '>=', $from)->whereDate('check_in', '<=', $to);
        })->with('booking:id,booking_number,check_in,check_out,checked_in_at')->orderBy('id')->get();

        $filename = 'frro_form_c_' . $from . '_to_' . $to . '.csv';
        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, ['Full Name', 'Passport Number', 'Passport Expiry', 'Country of Citizenship', 'Visa Number', 'Visa Type', 'Visa Expiry', 'Port of Entry', 'Date of Arrival in India', 'Address in Home Country', 'Mobile', 'Email', 'Booking Number', 'Check-in', 'Check-out', 'Room Numbers', 'Submission Status']);
        foreach ($rows as $row) {
            fputcsv($handle, [
                $row->full_name, $row->passport_number, $row->passport_expiry_date,
                $row->country_of_citizenship, $row->visa_number, $row->visa_type,
                $row->visa_expiry_date, $row->port_of_entry_in_india, $row->date_of_arrival_in_india,
                $row->address_in_home_country, $row->mobile_phone, $row->email_address,
                $row->booking?->booking_number, $row->booking?->check_in, $row->booking?->check_out,
                $row->booking ? $row->booking->roomNumbersText() : '',
                $row->submission_status ?? 'captured',
            ]);
        }
        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        if (Schema::hasColumn('guest_frro_compliances', 'frro_exported_at')) {
            GuestFrroCompliance::whereIn('id', $rows->pluck('id'))->update(['frro_exported_at' => now()]);
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /** Pre-filled Form C PDF for one guest, from the captured record. */
    public function pdf($id)
    {
        $ownerId = (int) (auth('sanctum')->user()->id ?? getOwnerParentId());
        $row = GuestFrroCompliance::whereHas('booking', fn ($q) => $q->where('owner_id', $ownerId))
            ->with('booking')
            ->findOrFail($id);

        $countdowns = $this->countdowns($row);
        $fields = [
            'Full name' => $row->full_name,
            'Nationality type' => $row->nationality_type,
            'Passport number' => $row->passport_number,
            'Passport expiry' => $row->passport_expiry_date,
            'Country of citizenship' => $row->country_of_citizenship,
            'Visa number' => $row->visa_number,
            'Visa type' => $row->visa_type,
            'Visa expiry' => $row->visa_expiry_date,
            'Port of entry in India' => $row->port_of_entry_in_india,
            'Date of arrival in India' => $row->date_of_arrival_in_india,
            'Address in home country' => $row->address_in_home_country,
            'Mobile' => $row->mobile_phone,
            'Email' => $row->email_address,
            'Booking number' => $row->booking?->booking_number,
            'Rooms' => $row->booking ? $row->booking->roomNumbersText() : '',
            'Check-in' => $row->booking?->check_in,
            'Check-out' => $row->booking?->check_out,
            'FRRO 24h deadline' => $countdowns['deadline_24h_at'],
            'Submission status' => $row->submission_status ?? 'captured',
        ];

        $rowsHtml = '';
        foreach ($fields as $label => $value) {
            $rowsHtml .= '<tr><th>' . htmlspecialchars($label) . '</th><td>' . htmlspecialchars((string) ($value ?? '')) . '</td></tr>';
        }
        $html = '<!DOCTYPE html><html><head><meta charset="utf-8"><title>Form C — ' . htmlspecialchars((string) ($row->full_name ?? '')) . '</title>'
            . '<style>body{font-family:sans-serif;font-size:12px}table{width:100%;border-collapse:collapse}th,td{border:1px solid #999;padding:6px;text-align:left}th{width:40%;background:#f4f4f4}</style></head><body>'
            . '<h2>Form C — Foreigner Registration (pre-filled)</h2>'
            . '<p>Generated ' . now()->format('Y-m-d H:i') . ' from the captured guest record. Submit via the FRRO portal (indianfrro.gov.in); this PDF is the pre-filled form, not a portal submission.</p>'
            . '<table>' . $rowsHtml . '</table></body></html>';

        $pdf = PDF::loadHTML($html);

        return $pdf->download('form_c_' . ($row->booking?->booking_number ?? $row->id) . '.pdf');
    }
}
