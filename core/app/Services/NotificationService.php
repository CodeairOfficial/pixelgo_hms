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
     * Send notification to a specific owner/staff member
     */
    public function notifyUser($userId, $title, $message, $clickUrl = null)     
    {
        try {
            $notif = new OwnerNotification();
            $notif->owner_id = $userId;
            $notif->title = $title;
            $notif->message = $message;
            $notif->click_url = $clickUrl;
            $notif->is_read = 0;
            $notif->save();

            $this->sendPushNotification($userId, $title, $message);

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
    protected function sendPushNotification($userId, $title, $message)
    {
        $tokens = DeviceToken::where('owner_id', $userId)->pluck('token')->toArray();
        if (!empty($tokens)) {
            $this->sendPushNotificationForTokens($tokens, $title, $message);
        }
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
    public function sendPushNotificationForTokens(array $tokens, string $title, string $message)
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
                $data = [
                    "message" => [
                        "token" => $deviceToken,
                        "notification" => [
                            "title" => $title,
                            "body" => $message,
                        ]
                    ]
                ];

                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $access_token,
                    'Content-Type' => 'application/json',
                ])->post("https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send", $data);

                if (!$response->successful()) {
                    \Log::error("FCM Send Failed: " . $response->body());
                }
            }

        } catch (\Exception $e) {
            \Log::error('Push Notification Error: ' . $e->getMessage());
        }
    }

    public function notifyByRole($ownerParentId, array $roles, $title, $message)
    {
        $staff = Owner::where('parent_id', $ownerParentId)
            ->whereHas('role', function ($q) use ($roles) {
                $q->whereIn('name', $roles);
            })->get();

        foreach ($staff as $user) {
            $this->notifyUser($user->id, $title, $message);

            // Send WhatsApp message to staff if they have a mobile number
            if ($user->mobile && gs('wn')) {
                try {
                    $recipient = (object) [
                        'fullname' => $user->firstname . ' ' . $user->lastname,
                        'mobileNumber' => $user->dial_code . $user->mobile,
                        'email' => $user->email,
                        'username' => $user->username,
                        'owner_id' => $ownerParentId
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
