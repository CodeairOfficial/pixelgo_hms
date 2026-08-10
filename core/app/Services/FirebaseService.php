<?php

namespace App\Services;

use App\Models\DeviceToken;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FirebaseService
{
    protected static $projectId = 'pixelgohms';
    protected static $credentialsPath;

    public static function init()
    {
        self::$credentialsPath = storage_path('app/firebase/firebase_credentials.json');
    }

    /**
     * Get OAuth2 Access Token from Service Account JSON
     */
    private static function getAccessToken()
    {
        self::init();

        if (!file_exists(self::$credentialsPath)) {
            Log::error('Firebase credentials JSON missing at: ' . self::$credentialsPath);
            return null;
        }

        $serviceAccount = json_decode(file_get_contents(self::$credentialsPath), true);
        if (!$serviceAccount || !isset($serviceAccount['private_key'])) {
            return null;
        }

        $now = time();
        $header = base64_encode(json_encode(['alg' => 'RS256', 'typ' => 'JWT']));
        $payload = base64_encode(json_encode([
            'iss' => $serviceAccount['client_email'],
            'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
            'aud' => 'https://oauth2.googleapis.com/token',
            'exp' => $now + 3600,
            'iat' => $now
        ]));

        $privateKey = $serviceAccount['private_key'];
        openssl_sign($header . '.' . $payload, $signature, $privateKey, 'SHA256');
        $jwt = $header . '.' . $payload . '.' . base64_encode($signature);

        $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion' => $jwt
        ]);

        return $response->json()['access_token'] ?? null;
    }

    /**
     * Send Real-Time FCM Push Notification
     */
    public static function sendPushNotification($deviceToken, $title, $body, $data = [])
    {
        $accessToken = self::getAccessToken();
        if (!$accessToken) {
            Log::warning('FCM Push Skipped: Unable to generate access token.');
            return false;
        }

        $url = 'https://fcm.googleapis.com/v1/projects/' . self::$projectId . '/messages:send';

        $payload = [
            'message' => [
                'token' => $deviceToken,
                'notification' => [
                    'title' => $title,
                    'body' => $body,
                ],
                'data' => array_merge([
                    'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
                    'sound' => 'default'
                ], $data),
                'android' => [
                    'priority' => 'high',
                    'notification' => [
                        'sound' => 'default',
                        'channel_id' => 'pixelgo_hms_high_importance'
                    ]
                ],
                'apns' => [
                    'payload' => [
                        'aps' => [
                            'sound' => 'default'
                        ]
                    ]
                ]
            ]
        ];

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $accessToken,
            'Content-Type' => 'application/json'
        ])->post($url, $payload);

        return $response->successful();
    }

    /**
     * Lifecycle Notification Triggers
     */
    public static function sendKotNotification($tableNo, $kotId)
    {
        $tokens = DeviceToken::pluck('token')->toArray();
        foreach ($tokens as $token) {
            self::sendPushNotification(
                $token,
                "🔔 NEW KOT RECEIVED: Table T-0{$tableNo}",
                "Order #{$kotId} fired to Kitchen KDS. Tap to prepare.",
                ['type' => 'kot_new', 'kot_id' => (string)$kotId]
            );
        }
    }

    public static function sendGuestRequestNotification($roomNo, $requestType)
    {
        $tokens = DeviceToken::pluck('token')->toArray();
        foreach ($tokens as $token) {
            self::sendPushNotification(
                $token,
                "🛎️ NEW GUEST REQUEST: Room {$roomNo}",
                "Guest requested: {$requestType}. Tap to accept.",
                ['type' => 'guest_request', 'room' => (string)$roomNo]
            );
        }
    }
}
