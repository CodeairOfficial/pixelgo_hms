<?php

namespace App\Services\ChannelManager\Providers;

use App\Contracts\ChannelManagerProvider;
use App\Models\Hotel;
use App\Models\RoomType;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Channex Developer-First API Channel Manager implementation.
 *
 * Documentation: https://docs.channex.io/
 */
class ChannexChannelManager implements ChannelManagerProvider
{
    public function name(): string
    {
        return 'channex';
    }

    public function isConfigured(): bool
    {
        $apiKey = $this->getApiKey();
        return !empty($apiKey);
    }

    public function pushAvailability(array $payload): array
    {
        if (!$this->isConfigured()) {
            return ['ok' => false, 'error' => 'Channex API Key not configured.'];
        }

        try {
            $hotel = Hotel::find($payload['hotel_id']);
            if (!$hotel || !$hotel->channex_property_id) {
                return ['ok' => false, 'error' => 'Hotel Channex Property ID not configured.'];
            }

            $roomType = RoomType::find($payload['room_type_id']);
            if (!$roomType || !$roomType->channex_room_type_id) {
                return ['ok' => false, 'error' => 'Room Type Channex ID not mapped.'];
            }

            // Channex expects values array
            $response = Http::withHeaders([
                'user-api-key' => $this->getApiKey(),
                'Content-Type' => 'application/json',
            ])
            ->baseUrl($this->baseUrl())
            ->post('/availability', [
                'values' => [
                    [
                        'date'         => $payload['from'], // e.g. YYYY-MM-DD
                        'property_id'  => $hotel->channex_property_id,
                        'room_type_id' => $roomType->channex_room_type_id,
                        'availability' => (int) $payload['allocation'],
                    ]
                ]
            ]);

            return $response->successful()
                ? ['ok' => true, 'response' => $response->json()]
                : ['ok' => false, 'error' => 'Channex HTTP ' . $response->status() . ': ' . $response->body()];
        } catch (\Throwable $e) {
            Log::warning('Channex pushAvailability failed: ' . $e->getMessage());
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    public function pushRate(array $payload): array
    {
        if (!$this->isConfigured()) {
            return ['ok' => false, 'error' => 'Channex API Key not configured.'];
        }

        try {
            $hotel = Hotel::find($payload['hotel_id']);
            if (!$hotel || !$hotel->channex_property_id) {
                return ['ok' => false, 'error' => 'Hotel Channex Property ID not configured.'];
            }

            $roomType = RoomType::find($payload['room_type_id']);
            if (!$roomType || !$roomType->channex_rate_plan_id) {
                return ['ok' => false, 'error' => 'Room Type Channex Rate Plan ID not mapped.'];
            }

            // Channex restrictions post to update rates
            $response = Http::withHeaders([
                'user-api-key' => $this->getApiKey(),
                'Content-Type' => 'application/json',
            ])
            ->baseUrl($this->baseUrl())
            ->post('/restrictions', [
                'values' => [
                    [
                        'date'         => $payload['date'],
                        'property_id'  => $hotel->channex_property_id,
                        'rate_plan_id' => $roomType->channex_rate_plan_id,
                        'rate'         => (int) $payload['rate'],
                    ]
                ]
            ]);

            return $response->successful()
                ? ['ok' => true, 'response' => $response->json()]
                : ['ok' => false, 'error' => 'Channex HTTP ' . $response->status() . ': ' . $response->body()];
        } catch (\Throwable $e) {
            Log::warning('Channex pushRate failed: ' . $e->getMessage());
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    public function pullReservations(int $hotelId, string $since): array
    {
        if (!$this->isConfigured()) {
            return ['ok' => false, 'reservations' => [], 'error' => 'Channex API Key not configured.'];
        }

        try {
            $hotel = Hotel::find($hotelId);
            if (!$hotel || !$hotel->channex_property_id) {
                return ['ok' => false, 'reservations' => [], 'error' => 'Hotel Channex Property ID not configured.'];
            }

            // Retrieve bookings from Channex since timestamp
            $response = Http::withHeaders([
                'user-api-key' => $this->getApiKey(),
            ])
            ->baseUrl($this->baseUrl())
            ->get('/bookings', [
                'filter[property_id]' => $hotel->channex_property_id,
                'filter[updated_at][gte]' => $since,
            ]);

            if (!$response->successful()) {
                return ['ok' => false, 'reservations' => [], 'error' => 'Channex HTTP ' . $response->status()];
            }

            // Parse reservations to normalize to standard structure required by ChannelManagerSyncService
            $rawBookings = $response->json('data') ?? [];
            $normalized = [];

            foreach ($rawBookings as $b) {
                $attrs = $b['attributes'] ?? [];
                
                // Fetch customer details if nested
                $guestName = $attrs['customer']['name'] ?? $attrs['customer']['first_name'] ?? 'OTA Guest';
                if (isset($attrs['customer']['last_name'])) {
                    $guestName .= ' ' . $attrs['customer']['last_name'];
                }

                $normalized[] = [
                    'external_id' => $b['id'],
                    'channel'     => $attrs['ota_name'] ?? 'ota',
                    'guest_name'  => $guestName,
                    'guest_email' => $attrs['customer']['email'] ?? null,
                    'guest_phone' => $attrs['customer']['phone'] ?? null,
                    'check_in'    => $attrs['checkin_date'] ?? null,
                    'check_out'   => $attrs['checkout_date'] ?? null,
                    'total_rooms' => count($attrs['rooms'] ?? [1]),
                    'total_amount'=> (float) ($attrs['amount'] ?? 0),
                ];
            }

            return [
                'ok'           => true,
                'reservations' => $normalized,
            ];
        } catch (\Throwable $e) {
            Log::warning('Channex pullReservations failed: ' . $e->getMessage());
            return ['ok' => false, 'reservations' => [], 'error' => $e->getMessage()];
        }
    }

    protected function getApiKey(): ?string
    {
        $config = json_decode(gs('channex_config'));
        return env('CHANNEX_API_KEY') ?: ($config->api_key ?? null);
    }

    protected function baseUrl(): string
    {
        return env('CHANNEX_BASE_URL') ?: 'https://api.channex.io/api/v1';
    }
}
