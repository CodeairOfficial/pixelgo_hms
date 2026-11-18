<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Privacy\DpdpController;
use App\Models\DpdpConsentLog;
use App\Models\DpdpErasureRequest;
use App\Models\Hotel;
use App\Models\Owner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

/**
 * S3 audit fix: the vendor app's Privacy Dashboard had two buttons that
 * only showed snackbars — "Export My Data" created no file and "Request
 * Data Erasure" logged nothing. Both are now real:
 *
 *   POST /api/owner/privacy/export-url — mints a short-lived signed URL
 *        (same pattern as the excise register + KYC downloads) that the
 *        app opens with launchUrl; the signed web route streams the
 *        owner's own data as a JSON file.
 *   POST /api/owner/privacy/erasure-request — creates a real
 *        DpdpErasureRequest row + admin notification via DpdpController,
 *        using the authenticated owner's email (no email input needed).
 *   GET  /privacy/export-file/{owner} (web, signed middleware) — streams
 *        the export. Safe fields only: no password hash, tokens or ID
 *        document paths.
 */
class PrivacyController extends Controller
{
    public function exportUrl(Request $request)
    {
        $owner = auth()->user();
        $url = URL::temporarySignedRoute(
            'privacy.export.file',
            now()->addMinutes(10),
            ['owner' => $owner->id]
        );

        return responseSuccess('signed_url', ['Export link issued'], ['url' => $url]);
    }

    public function exportFile(Request $request, $ownerId)
    {
        $owner = Owner::findOrFail((int) $ownerId);

        $export = [
            'dpdp_notice' => 'Digital Personal Data Protection Act 2023 Data Export',
            'export_timestamp' => now()->toIso8601String(),
            'data_fiduciary' => 'PixelGo HMS India',
            'user_profile' => $owner->only([
                'id', 'firstname', 'lastname', 'email', 'mobile', 'created_at',
            ]),
            'hotels' => Hotel::where('owner_id', $owner->id)
                ->get(['id', 'name', 'created_at']),
            'recent_dpdp_consents' => DpdpConsentLog::where('user_id', $owner->id)
                ->where('user_type', 'owner')
                ->latest()->take(10)
                ->get(['id', 'essential', 'analytics', 'marketing', 'dpdp_version', 'created_at']),
            'erasure_requests' => DpdpErasureRequest::where('email', $owner->email)
                ->latest()->take(10)
                ->get(['id', 'status', 'created_at']),
        ];

        return response()->streamDownload(function () use ($export) {
            echo json_encode($export, JSON_PRETTY_PRINT);
        }, 'pixelgo_my_data_dpdp.json', ['Content-Type' => 'application/json']);
    }

    public function requestErasure(Request $request)
    {
        $request->validate(['reason' => 'nullable|string|max:500']);
        $request->merge(['email' => auth()->user()->email]);

        return (new DpdpController)->requestErasure($request);
    }
}
