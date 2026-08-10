<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\MuhuratDate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * Sprint 2.2 — Muhurat calendar admin.
 *
 * Vendors browse + add per-vendor overrides; admin-curated global rows
 * (owner_id null) cascade to everyone unless explicitly overridden.
 *
 * The pricing engine consumes these by calling
 * `MuhuratDate::visibleTo($ownerId)->forPricableType($type)->whereDate('date', $d)`
 * at rate-lookup time and stacking the multiplier onto any matching rule.
 */
class MuhuratCalendarController extends Controller
{
    public function index(Request $request)
    {
        $ownerId = (int) (getOwnerParentId() ?? auth()->guard('owner')->id());
        $pricableType = $request->input('pricable_type');

        $query = MuhuratDate::visibleTo($ownerId);
        if ($pricableType) {
            $query->forPricableType($pricableType);
        }
        if ($request->filled('year')) {
            $query->whereYear('date', (int) $request->year);
        }

        $dates = $query->orderBy('date')->get();

        return responseSuccess('success', ['Muhurat calendar fetched'], [
            'dates' => $dates,
            'year'  => $request->input('year', (int) date('Y')),
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'date'       => 'required|date',
            'name'       => 'required|string|max:191',
            'region'     => 'nullable|string|max:64',
            'multiplier' => 'required|numeric|min:0.1|max:10',
            'applies_to' => 'nullable|array',
            'applies_to.*' => 'in:room_type,resort_package,event_venue',
            'notes'      => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', [$validator->errors()->first()]);
        }

        $ownerId = (int) (getOwnerParentId() ?? auth()->guard('owner')->id());

        $row = MuhuratDate::updateOrCreate(
            ['owner_id' => $ownerId, 'date' => $request->date, 'name' => $request->name],
            [
                'region'     => $request->region,
                'multiplier' => (float) $request->multiplier,
                'applies_to' => $request->applies_to,
                'notes'      => $request->notes,
            ]
        );

        return responseSuccess('success', ['Muhurat date saved'], ['date' => $row]);
    }

    public function destroy($id)
    {
        $ownerId = (int) (getOwnerParentId() ?? auth()->guard('owner')->id());
        $row = MuhuratDate::where('owner_id', $ownerId)->find($id);
        if (!$row) {
            return responseError('validation_error', ['Muhurat date not found or not editable.']);
        }
        $row->delete();
        return responseSuccess('success', ['Muhurat date deleted.']);
    }

    /**
     * Bulk CSV-style upload — accepts an array of rows. Used by admin to seed
     * the annual panchang in one shot.
     */
    public function bulkUpload(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'rows'              => 'required|array|min:1',
            'rows.*.date'       => 'required|date',
            'rows.*.name'       => 'required|string|max:191',
            'rows.*.region'     => 'nullable|string|max:64',
            'rows.*.multiplier' => 'required|numeric|min:0.1|max:10',
            'rows.*.applies_to' => 'nullable|array',
            'rows.*.notes'      => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', [$validator->errors()->first()]);
        }

        $ownerId = (int) (getOwnerParentId() ?? auth()->guard('owner')->id());
        $saved = 0;
        foreach ($request->rows as $row) {
            MuhuratDate::updateOrCreate(
                ['owner_id' => $ownerId, 'date' => $row['date'], 'name' => $row['name']],
                [
                    'region'     => $row['region'] ?? null,
                    'multiplier' => (float) $row['multiplier'],
                    'applies_to' => $row['applies_to'] ?? null,
                    'notes'      => $row['notes'] ?? null,
                ]
            );
            $saved++;
        }
        return responseSuccess('success', ["$saved muhurat date(s) saved."], ['count' => $saved]);
    }
}
