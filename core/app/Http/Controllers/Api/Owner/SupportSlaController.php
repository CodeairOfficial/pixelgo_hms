<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\SupportSetting;
use Illuminate\Http\Request;

/**
 * C6 — human support SLA. Per hotel: a NAMED support owner, published
 * response times, a WhatsApp support line, and night cover for
 * check-in hours. The WhatsApp number comes from settings — it is
 * never hardcoded. The public endpoint lets a hotel's own site show
 * its real support hours instead of a claim the code cannot enforce.
 *
 * Note on the 24/7 claim: marketing blades (support-center.blade.php
 * and others) still print "24/7 support". Those blades belong to the
 * defects stream, not this one; this controller publishes the REAL
 * hours so the claim can be replaced with true data.
 */
class SupportSlaController extends Controller
{
    /** Owner view/edit of their own support settings. */
    public function show(Request $request)
    {
        $owner = auth('sanctum')->user();
        $settings = SupportSetting::forOwner((int) $owner->id);

        return responseSuccess('support_settings', ['Support settings fetched'], ['settings' => $settings]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'support_owner_name' => 'nullable|string|max:255',
            'support_owner_email' => 'nullable|email|max:255',
            'whatsapp_number' => 'nullable|string|max:30',
            'response_hours_standard' => 'nullable|integer|min:1|max:72',
            'response_hours_urgent' => 'nullable|integer|min:1|max:72',
            'night_cover_start' => 'nullable|string|size:5',
            'night_cover_end' => 'nullable|string|size:5',
            'night_cover_note' => 'nullable|string|max:500',
        ]);

        $owner = auth('sanctum')->user();
        $settings = SupportSetting::forOwner((int) $owner->id);
        $settings->fill($request->only([
            'support_owner_name', 'support_owner_email', 'whatsapp_number',
            'response_hours_standard', 'response_hours_urgent',
            'night_cover_start', 'night_cover_end', 'night_cover_note',
        ]));
        $settings->save();

        return responseSuccess('success', ['Support settings saved'], ['settings' => $settings->fresh()]);
    }

    /** Public: published response times + WhatsApp line for an owner. */
    public function publicSla(Request $request, $ownerId)
    {
        $settings = SupportSetting::where('owner_id', (int) $ownerId)->first();
        if (!$settings) {
            return response()->json([
                'status' => 'success',
                'data' => [
                    'support_owner_name' => null,
                    'response_hours_standard' => (int) config('pixelgo_competitor.support.response_hours_standard', 4),
                    'response_hours_urgent' => (int) config('pixelgo_competitor.support.response_hours_urgent', 1),
                    'night_cover' => [
                        'start' => config('pixelgo_competitor.support.night_cover_start', '18:00'),
                        'end' => config('pixelgo_competitor.support.night_cover_end', '08:00'),
                    ],
                    'whatsapp_number' => config('pixelgo_competitor.support.whatsapp_number'),
                    'note' => 'Support hours are published per hotel; PixelGo does not claim 24/7 cover unless a hotel publishes it.',
                ],
            ]);
        }

        return response()->json([
            'status' => 'success',
            'data' => [
                'support_owner_name' => $settings->support_owner_name,
                'support_owner_email' => $settings->support_owner_email,
                'response_hours_standard' => $settings->response_hours_standard,
                'response_hours_urgent' => $settings->response_hours_urgent,
                'night_cover' => [
                    'start' => $settings->night_cover_start,
                    'end' => $settings->night_cover_end,
                    'note' => $settings->night_cover_note,
                ],
                'whatsapp_number' => $settings->whatsapp_number,
            ],
        ]);
    }
}
