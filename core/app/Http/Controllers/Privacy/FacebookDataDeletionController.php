<?php

namespace App\Http\Controllers\Privacy;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use App\Models\DpdpErasureRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Facebook data-deletion callback URL (social-login blocker, §5.11).
 *
 * This is a DIFFERENT endpoint from the DPDP erasure-request flow
 * (POST /privacy/erasure-request): Facebook requires a dedicated
 * callback URL in the app settings, and POSTs a `signed_request` to it
 * when a user removes the app or asks Facebook to delete their data.
 * The callback must verify the signed request against the Facebook app
 * secret and answer with a JSON {url, confirmation_code} pair.
 *
 * What this endpoint does NOT do: it does not delete the user row on
 * the spot. It records a DpdpErasureRequest (status pending) and an
 * AdminNotification, exactly like the DPDP flow, so the DPO reviews and
 * fulfils the erasure — deleting a User row inline would break booking
 * foreign keys and strand a guest who only ever signed in with
 * Facebook. The returned `url` is the DPDP status page.
 */
class FacebookDataDeletionController extends Controller
{
    /**
     * GET /privacy/facebook-data-deletion — human-readable instructions
     * page (Meta/Facebook App compliance). Distinct from handle() below,
     * which is the POST signed_request callback Facebook calls.
     */
    public function show()
    {
        $pageTitle = 'Facebook Data Deletion';
        return view('privacy.facebook_data_deletion', compact('pageTitle'));
    }

    public function handle(Request $request)
    {
        $signedRequest = (string) $request->input('signed_request', '');
        if ($signedRequest === '' || !str_contains($signedRequest, '.')) {
            return response()->json(['error' => 'Missing signed_request.'], 400);
        }

        [$encodedSig, $encodedPayload] = explode('.', $signedRequest, 2);
        $payload = json_decode($this->base64UrlDecode($encodedPayload), true);
        if (!is_array($payload) || empty($payload['user_id'])) {
            return response()->json(['error' => 'Invalid signed_request payload.'], 400);
        }

        $secret = $this->facebookAppSecret();
        if ($secret === null || $secret === '') {
            return response()->json(['error' => 'Facebook app secret is not configured.'], 400);
        }

        $expectedSig = hash_hmac('sha256', $encodedPayload, $secret, true);
        if (!hash_equals($expectedSig, $this->base64UrlDecode($encodedSig))) {
            return response()->json(['error' => 'signed_request signature verification failed.'], 400);
        }

        $facebookUserId = (string) $payload['user_id'];
        $user = User::where('provider_id', $facebookUserId)->first();

        if (!$user) {
            Log::info('Facebook data deletion callback for unknown user.', ['facebook_user_id' => $facebookUserId]);
            return response()->json([
                'url' => route('dpdp.mydata'),
                'confirmation_code' => 'FBDEL-unknown-' . Str::random(6),
            ]);
        }

        $erasure = DpdpErasureRequest::create([
            'user_id' => $user->id,
            'email' => $user->email,
            'request_type' => 'erasure',
            'reason' => 'Facebook data deletion callback for Facebook user ' . $facebookUserId,
            'status' => 'pending',
        ]);

        $adminNotification = new AdminNotification();
        $adminNotification->user_id = $user->id;
        $adminNotification->title = 'Facebook data deletion request #' . $erasure->id . ' for user ' . $user->email;
        $adminNotification->save();

        return response()->json([
            'url' => route('dpdp.mydata'),
            'confirmation_code' => 'FBDEL-' . $erasure->id . '-' . Str::random(6),
        ]);
    }

    private function facebookAppSecret(): ?string
    {
        try {
            $credentials = gs('socialite_credentials');
            return $credentials->facebook->client_secret ?? null;
        } catch (\Throwable $e) {
            Log::warning('Facebook data deletion callback: could not read socialite credentials: ' . $e->getMessage());
            return null;
        }
    }

    private function base64UrlDecode(string $input): string
    {
        return base64_decode(strtr($input, '-_', '+/') . str_repeat('=', (4 - strlen($input) % 4) % 4));
    }
}
