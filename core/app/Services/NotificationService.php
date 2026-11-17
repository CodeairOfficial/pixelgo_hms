<?php

namespace App\Services;

use App\Models\Owner;
use App\Models\OwnerNotification;
use App\Models\Role;
use App\Constants\RoleConstants;
use App\Models\DeviceToken;
use Illuminate\Support\Facades\Http;
use Google_Client;

class NotificationService
{
    /**
     * Send notification to a specific owner/staff member.
     *
     * $data carries the FCM deep-link payload (type, route, property_id,
     * outlet_id) so the app can switch scope on tap. $push=false writes
     * the inbox row only; the caller sends the push itself (used by
     * notifyRoleScope(), which filters device tokens by scope first).
     */
    public function notifyUser($userId, $title, $message, $clickUrl = null, array $data = [], bool $push = true)
    {
        try {
            $notif = new OwnerNotification();
            $notif->owner_id = $userId;
            $notif->title = $title;
            $notif->message = $message;
            $notif->click_url = $clickUrl;
            $notif->is_read = 0;
            $notif->save();

            if ($push) {
                $this->sendPushNotification($userId, $title, $message, $data);
            }

            return true;
        } catch (\Exception $e) {
            \Log::error('Notification Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * C8: booking notification with the room number in it. Every booking
     * notification and confirmation goes through here so a guest or owner
     * never gets a booking message without a room number. $event is
     * 'checked_in', 'checked_out', 'confirmed' or 'updated'.
     */
    public function notifyBooking(\App\Models\Booking $booking, string $event): bool
    {
        $rooms = $booking->roomNumbersText();
        $roomPart = $rooms !== '' ? ' — Room ' . $rooms : ' — room not assigned yet';
        $labels = [
            'checked_in' => 'checked in',
            'checked_out' => 'checked out',
            'confirmed' => 'confirmed',
            'updated' => 'updated',
        ];
        $verb = $labels[$event] ?? $event;
        $title = 'Booking ' . $booking->booking_number . $roomPart;
        $message = 'Booking ' . $booking->booking_number . ' (' . $verb . ')' . $roomPart
            . ' — ' . $booking->check_in . ' to ' . $booking->check_out . '.';

        $ok = $this->notifyUser($booking->owner_id, $title, $message);
        if ($booking->user_id) {
            $this->notifyGuestUser($booking->user_id, $title, $message);
        }

        return $ok;
    }

    /**
     * Send notification to a guest/customer user
     */
    public function notifyGuestUser($userId, $title, $message, $clickUrl = null)
    {
        try {
            $tokens = DeviceToken::where('user_id', $userId)->pluck('token')->toArray();
            if (!empty($tokens)) {
                $this->sendPushNotificationForTokens($tokens, $title, $message);
            }
            return true;
        } catch (\Exception $e) {
            \Log::error('Guest User Notification Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send FCM Push Notification using HTTP v1 API
     */
    protected function sendPushNotification($userId, $title, $message, array $data = [])
    {
        $tokens = DeviceToken::where('owner_id', $userId)->pluck('token')->toArray();
        if (!empty($tokens)) {
            $this->sendPushNotificationForTokens($tokens, $title, $message, $data);
        }
    }

    /**
     * B4: push to one user's devices whose registered scope matches the
     * target scope. Tokens with NULL property/outlet columns are all-scope
     * tokens (registered before the scope columns existed) and match any
     * target. Returns the number of tokens messaged.
     */
    public function sendPushNotificationToScopedTokens($userId, $title, $message, array $data = [], $propertyId = null, $outletId = null): int
    {
        $query = DeviceToken::where('owner_id', $userId);
        if ($propertyId) {
            $query->where(function ($q) use ($propertyId) {
                $q->whereNull('property_id')->orWhere('property_id', $propertyId);
            });
        }
        if ($outletId) {
            $query->where(function ($q) use ($outletId) {
                $q->whereNull('outlet_id')->orWhere('outlet_id', $outletId);
            });
        }
        $tokens = $query->pluck('token')->toArray();
        if (!empty($tokens)) {
            $this->sendPushNotificationForTokens($tokens, $title, $message, $data);
        }
        return count($tokens);
    }

    /**
     * Dispatch FCM Push Notification payload to a set of device tokens.
     *
     * Group 6 (FA-087): the credentials path was hardcoded to
     * storage/app/firebase_credentials.json, but .env already points at
     * storage/app/firebase/firebase_credentials.json — two different
     * paths, neither existing. Read the .env path; the project id comes
     * from the file itself (fallback: FIREBASE_PROJECT_ID). Until the
     * user uploads the pixelgohms service-account file, this logs and
     * skips instead of throwing.
     */
    public function sendPushNotificationForTokens(array $tokens, string $title, string $message, array $data = [])
    {
        try {
            if (empty($tokens)) return;

            $credentialsFilePath = storage_path(env('FIREBASE_CREDENTIALS_PATH', 'app/firebase/firebase_credentials.json'));

            if (!file_exists($credentialsFilePath)) {
                \Log::info("FCM v1 Notification skipped: Missing firebase_credentials.json at $credentialsFilePath");
                return;
            }

            $client = new Google_Client();
            $client->setAuthConfig($credentialsFilePath);
            $client->addScope('https://www.googleapis.com/auth/firebase.messaging');
            $client->fetchAccessTokenWithAssertion();

            $token = $client->getAccessToken();
            if (!isset($token['access_token'])) {
                throw new \Exception("Failed to obtain FCM access token");
            }
            $access_token = $token['access_token'];

            // We need the project ID from the JSON file to construct the endpoint
            $credentials = json_decode(file_get_contents($credentialsFilePath), true);
            $projectId = $credentials['project_id'] ?? env('FIREBASE_PROJECT_ID');
            if (!$projectId) {
                throw new \Exception("FCM project id not found in credentials file or FIREBASE_PROJECT_ID");
            }

            foreach ($tokens as $deviceToken) {
                $payload = [
                    "message" => [
                        "token" => $deviceToken,
                        "notification" => [
                            "title" => $title,
                            "body" => $message,
                        ],
                        // B4: deep-link payload. The vendor app reads
                        // property_id / outlet_id / route on tap and
                        // switches scope before navigating.
                        "data" => array_merge([
                            "click_action" => "FLUTTER_NOTIFICATION_CLICK",
                        ], array_map('strval', $data)),
                    ]
                ];

                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $access_token,
                    'Content-Type' => 'application/json',
                ])->post("https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send", $payload);

                if (!$response->successful()) {
                    \Log::error("FCM Send Failed: " . $response->body());
                }
            }

        } catch (\Exception $e) {
            \Log::error('Push Notification Error: ' . $e->getMessage());
        }
    }

    /**
     * B4: notify every staff member holding one of $roles, at one scope.
     *
     * Role filter: staff whose role name is in $roles (template names from
     * RoleTemplates, e.g. 'Housekeeper', 'Property Manager'). The main
     * owner is included when 'Owner' is in $roles.
     * Scope filter: when $outletId is given, only staff authorised for
     * that outlet (staff_outlets pivot) are notified, and the push goes
     * only to their devices registered at that scope. $data is the FCM
     * deep-link payload (route, property_id, outlet_id, ...).
     */
    public function notifyRoleScope($vendorId, array $roles, $title, $message, array $data = [], $propertyId = null, $outletId = null): int
    {
        $notified = 0;

        if (in_array('Owner', $roles, true)) {
            $this->notifyUser($vendorId, $title, $message, null, $data, false);
            $notified += $this->sendPushNotificationToScopedTokens($vendorId, $title, $message, $data, $propertyId, $outletId);
        }

        $staff = Owner::where('parent_id', $vendorId)
            ->whereHas('role', function ($q) use ($roles) {
                $q->whereIn('name', $roles);
            })->get();

        foreach ($staff as $user) {
            if ($outletId) {
                try {
                    if (!in_array((int) $outletId, $user->authorisedOutletIds(), true)) {
                        continue;
                    }
                } catch (\Throwable $e) {
                    // If the outlet check itself fails, do not silently
                    // drop the notification: fall through and notify.
                }
            }

            // Inbox row for every matched staff member; push only to
            // devices registered at the target scope.
            $this->notifyUser($user->id, $title, $message, null, $data, false);
            $this->sendPushNotificationToScopedTokens($user->id, $title, $message, $data, $propertyId, $outletId);
            $notified++;

            // Send WhatsApp message to staff if they have a mobile number
            if ($user->mobile && gs('wn')) {
                try {
                    $recipient = (object) [
                        'fullname' => $user->firstname . ' ' . $user->lastname,
                        'mobileNumber' => $user->dial_code . $user->mobile,
                        'email' => $user->email,
                        'username' => $user->username,
                        'owner_id' => $vendorId
                    ];
                    notify($recipient, 'DEFAULT', [
                        'subject' => $title,
                        'message' => "[$title] $message"
                    ], ['whatsapp'], false);
                } catch (\Exception $e) {
                    \Log::error("Failed to send staff WhatsApp notification: " . $e->getMessage());
                }
            }
        }

        return $notified;
    }

    public function notifyByRole($ownerParentId, array $roles, $title, $message, array $data = [], $propertyId = null, $outletId = null)
    {
        $this->notifyRoleScope($ownerParentId, $roles, $title, $message, $data, $propertyId, $outletId);
    }

    /**
     * Notify Management (Owner + Managers + Receptionists)
     */
    public function notifyManagement($ownerId, $title, $message)
    {
        // Notify the main owner
        $this->notifyUser($ownerId, $title, $message);

        // Notify managers and receptionists
        $this->notifyByRole($ownerId, RoleConstants::getManagementRoles(), $title, $message);
    }
    
    /**
     * Notify Housekeeping Staff
     */
    public function notifyHousekeeping($ownerId, $title, $message)
    {
        $this->notifyByRole($ownerId, ['Housekeeping', 'Housekeeper'], $title, $message);
    }

    /**
     * Notify Restaurant Staff
     */
    public function notifyRestaurant($ownerId, $title, $message)
    {
        $this->notifyByRole($ownerId, ['Restaurant', 'Waiter', 'Chef'], $title, $message);
    }
}
