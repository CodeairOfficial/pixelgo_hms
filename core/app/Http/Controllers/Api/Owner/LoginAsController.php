<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\Owner;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * B4: login-as (owner acts as one of their staff).
 *
 * Roadmap default, applied here: KEEP login-as, with audit, a visible
 * banner, and a 30-minute expiry. The old staff-impersonation routes
 * (GET login/{id} via loginUsingId) were removed (Group 1, FA-019/FA-029)
 * because they minted a session with no expiry and no audit trail; this
 * replacement mints a Sanctum token that expires after 30 minutes, records
 * the impersonator in cache + audit_logs, and the app shows a persistent
 * banner until the token is revoked via exit().
 *
 * The impersonated token is a normal staff token: every audit row written
 * while it is active carries impersonated_by = the owner's id.
 */
class LoginAsController extends Controller
{
    public const EXPIRY_MINUTES = 30;

    public function loginAs(Request $request, $staffId)
    {
        $owner = authOwner();
        if (!$owner || $owner->parent_id != 0) {
            return response()->json([
                'remark' => 'forbidden',
                'status' => 'error',
                'message' => ['error' => ['Only the main owner can use login-as.']],
            ], 403);
        }

        $staff = Owner::where('id', $staffId)->where('parent_id', $owner->id)->first();
        if (!$staff) {
            return responseError('staff_not_found', ['Staff member not found.']);
        }
        if ($staff->status != 1) {
            return responseError('staff_disabled', ['That staff account is disabled.']);
        }

        $expiresAt = now()->addMinutes(self::EXPIRY_MINUTES);
        $token = $staff->createToken('login-as', ['*'], $expiresAt);

        Cache::put('login_as:' . $token->accessToken->id, [
            'by_owner_id' => $owner->id,
            'by_owner_name' => trim(($owner->firstname ?? '') . ' ' . ($owner->lastname ?? '')) ?: ($owner->username ?? 'Owner'),
            'staff_id' => $staff->id,
            'expires_at' => $expiresAt->toIso8601String(),
        ], self::EXPIRY_MINUTES * 60);

        AuditLogger::log('login_as_started', [
            'entity_type' => 'staff',
            'entity_id' => $staff->id,
            'details' => [
                'staff_name' => trim(($staff->firstname ?? '') . ' ' . ($staff->lastname ?? '')),
                'staff_email' => $staff->email,
                'expires_at' => $expiresAt->toIso8601String(),
            ],
        ]);

        return responseSuccess('login_as_started', ['Acting as staff for 30 minutes.'], [
            'token' => $token->plainTextToken,
            'token_type' => 'Bearer',
            'expires_at' => $expiresAt->toIso8601String(),
            'expires_in_minutes' => self::EXPIRY_MINUTES,
            'staff' => [
                'id' => $staff->id,
                'name' => trim(($staff->firstname ?? '') . ' ' . ($staff->lastname ?? '')),
                'email' => $staff->email,
                'role' => $staff->role?->name,
            ],
            'impersonated_by' => [
                'id' => $owner->id,
                'name' => trim(($owner->firstname ?? '') . ' ' . ($owner->lastname ?? '')) ?: ($owner->username ?? 'Owner'),
            ],
        ]);
    }

    public function exit(Request $request)
    {
        $owner = authOwner();
        $token = $owner?->currentAccessToken();

        if ($token) {
            Cache::forget('login_as:' . $token->id);
            AuditLogger::log('login_as_ended', [
                'details' => ['token_id' => $token->id],
            ]);
            $token->delete();
        }

        return responseSuccess('login_as_ended', ['Returned to your own account.']);
    }
}
