<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DigitalKeyController extends Controller
{
    /**
     * Get digital keys for authenticated user
     */
    public function index()
    {
        try {
            $user = auth('sanctum')->user();
            
            $keys = [
                'digital_keys' => $this->getDigitalKeys($user),
                'active_keys' => $this->getActiveKeys($user),
                'expired_keys' => $this->getExpiredKeys($user)
            ];

            $notify[] = 'Digital keys retrieved successfully';
            return responseSuccess('digital_keys', $notify, $keys);

        } catch (\Exception $e) {
            return responseError('failed', 'Failed to retrieve digital keys: ' . $e->getMessage());
        }
    }

    /**
     * Get digital key for specific booking
     */
    public function show($bookingId)
    {
        try {
            $user = auth('sanctum')->user();
            
            $key = $this->getDigitalKeyForBooking($user, $bookingId);
            
            if (!$key) {
                return responseError('not_found', 'Digital key not found for this booking');
            }

            $notify[] = 'Digital key retrieved successfully';
            return responseSuccess('digital_key', $notify, [
                'key' => $key
            ]);

        } catch (\Exception $e) {
            return responseError('failed', 'Failed to retrieve digital key: ' . $e->getMessage());
        }
    }

    /**
     * Activate digital key for booking
     */
    public function activate($bookingId)
    {
        try {
            $user = auth('sanctum')->user();
            
            $key = $this->getDigitalKeyForBooking($user, $bookingId);
            
            if (!$key) {
                return responseError('not_found', 'Digital key not found for this booking');
            }

            // Activate the key
            $key->status = 'active';
            $key->activated_at = now();
            $key->expires_at = now()->addDays(1);
            $key->save();

            $notify[] = 'Digital key activated successfully';
            return responseSuccess('key_activated', $notify, [
                'key' => $key
            ]);

        } catch (\Exception $e) {
            return responseError('failed', 'Failed to activate digital key: ' . $e->getMessage());
        }
    }

    /**
     * Deactivate digital key for booking
     */
    public function deactivate($bookingId)
    {
        try {
            $user = auth('sanctum')->user();
            
            $key = $this->getDigitalKeyForBooking($user, $bookingId);
            
            if (!$key) {
                return responseError('not_found', 'Digital key not found for this booking');
            }

            // Deactivate the key
            $key->status = 'inactive';
            $key->deactivated_at = now(); // Model might not have this, we'll just set status
            $key->save();

            $notify[] = 'Digital key deactivated successfully';
            return responseSuccess('key_deactivated', $notify, [
                'key' => $key
            ]);

        } catch (\Exception $e) {
            return responseError('failed', 'Failed to deactivate digital key: ' . $e->getMessage());
        }
    }

    /**
     * Share digital key with another user
     */
    public function share($bookingId, Request $request)
    {
        try {
            $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
                'email' => 'required|email',
                'permission_level' => 'sometimes|in:view,use,manage'
            ]);

            if ($validator->fails()) {
                return responseError('validation_error', $validator->errors());
            }

            $user = auth('sanctum')->user();
            
            $key = $this->getDigitalKeyForBooking($user, $bookingId);
            
            if (!$key) {
                return responseError('not_found', 'Digital key not found for this booking');
            }

            // Create share record
            $share = new \App\Models\DigitalKeyShare();
            $share->digital_key_id = $key->id;
            $share->shared_by = $user->id;
            $share->shared_with_email = $request->email;
            $share->permission_level = $request->permission_level ?? 'view';
            $share->shared_at = now();
            $share->expires_at = now()->addHours(24);
            $share->save();

            $notify[] = 'Digital key shared successfully';
            return responseSuccess('key_shared', $notify, [
                'share' => $share
            ]);

        } catch (\Exception $e) {
            return responseError('failed', 'Failed to share digital key: ' . $e->getMessage());
        }
    }

    /**
     * Helper methods
     */
    private function getDigitalKeys($user)
    {
        // If the user has active bookings but no key, generate one automatically.
        $activeBookings = \App\Models\Booking::where('user_id', $user->id)
            ->whereIn('status', [\App\Constants\Status::BOOKING_ACTIVE])
            ->get();
            
        foreach ($activeBookings as $booking) {
            \App\Models\DigitalKey::firstOrCreate(
                ['booking_id' => $booking->id, 'user_id' => $user->id],
                [
                    'key_code' => 'DK-' . strtoupper(\Illuminate\Support\Str::random(8)),
                    'status' => 'inactive'
                ]
            );
        }

        return \App\Models\DigitalKey::where('user_id', $user->id)
            ->with('booking', 'shares')
            ->get();
    }

    private function getActiveKeys($user)
    {
        return \App\Models\DigitalKey::where('user_id', $user->id)
            ->where('status', 'active')
            ->get();
    }

    private function getExpiredKeys($user)
    {
        return \App\Models\DigitalKey::where('user_id', $user->id)
            ->where('status', 'expired')
            ->get();
    }

    private function getDigitalKeyForBooking($user, $bookingId)
    {
        return \App\Models\DigitalKey::where('user_id', $user->id)
            ->where('booking_id', $bookingId)
            ->first();
    }
}