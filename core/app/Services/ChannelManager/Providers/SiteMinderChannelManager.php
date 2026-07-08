<?php

namespace App\Services\ChannelManager\Providers;

use App\Contracts\ChannelManagerProvider;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Sprint 8.1 — SiteMinder channel manager scaffold.
 *
 * SiteMinder uses the Channels API (https://developer.siteminder.com/) with
 * OAuth client-credentials. Endpoints + payload shapes are scaffolded here
 * against the documented API contract but credentials must come from
 * config('services.siteminder.*'). NO real credentials in this file.
 *
 * Production deployers set:
 *   SITEMINDER_CLIENT_ID, SITEMINDER_CLIENT_SECRET, SITEMINDER_BASE_URL,
 *   SITEMINDER_PROPERTY_ID
 * via env and the related config/services.php entries. Until set,
 * [[isConfigured]] returns false and the service falls back to
 * NullChannelManagerProvider.
 */
class SiteMinderChannelManager implements ChannelManagerProvider
{
    public function name(): string { return 'siteminder'; }

    public function isConfigured(): bool
    {
        return !empty(config('services.siteminder.client_id'))
            && !empty(config('services.siteminder.client_secret'))
            && !empty(config('services.siteminder.property_id'));
    }

    public function pushAvailability(array $payload): array
    {
        if (!$this->isConfigured()) {
            return ['ok' => false, 'error' => 'SiteMinder credentials missing.'];
        }
        try {
            $token = $this->getAccessToken();
            $response = Http::withToken($token)
                ->baseUrl($this->baseUrl())
                ->post('/availability', [
                    'propertyId'  => config('services.siteminder.property_id'),
                    'roomTypeId'  => $payload['room_type_id'],
                    'startDate'   => $payload['from'],
                    'endDate'     => $payload['to'],
                    'availability'=> $payload['allocation'],
                ]);
            return $response->successful()
                ? ['ok' => true, 'response' => $response->json()]
                : ['ok' => false, 'error' => 'SiteMinder HTTP ' . $response->status()];
        } catch (\Throwable $e) {
            Log::warning('SiteMinder pushAvailability failed: ' . $e->getMessage());
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    public function pushRate(array $payload): array
    {
        if (!$this->isConfigured()) {
            return ['ok' => false, 'error' => 'SiteMinder credentials missing.'];
        }
        try {
            $token = $this->getAccessToken();
            $response = Http::withToken($token)
                ->baseUrl($this->baseUrl())
                ->post('/rates', [
                    'propertyId' => config('services.siteminder.property_id'),
                    'roomTypeId' => $payload['room_type_id'],
                    'date'       => $payload['date'],
                    'rate'       => $payload['rate'],
                    'currency'   => $payload['currency'] ?? 'INR',
                ]);
            return $response->successful()
                ? ['ok' => true, 'response' => $response->json()]
                : ['ok' => false, 'error' => 'SiteMinder HTTP ' . $response->status()];
        } catch (\Throwable $e) {
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    public function pullReservations(int $hotelId, string $since): array
    {
        if (!$this->isConfigured()) {
            return ['ok' => false, 'reservations' => [], 'error' => 'SiteMinder credentials missing.'];
        }
        try {
            $token = $this->getAccessToken();
            $response = Http::withToken($token)
                ->baseUrl($this->baseUrl())
                ->get('/reservations', [
                    'propertyId' => config('services.siteminder.property_id'),
                    'since'      => $since,
                ]);
            if (!$response->successful()) {
                return ['ok' => false, 'reservations' => [], 'error' => 'SiteMinder HTTP ' . $response->status()];
            }
            return [
                'ok'           => true,
                'reservations' => $response->json('reservations') ?? [],
            ];
        } catch (\Throwable $e) {
            return ['ok' => false, 'reservations' => [], 'error' => $e->getMessage()];
        }
    }

    /**
     * OAuth client-credentials. In production cache the token until expiry;
     * for the scaffold we fetch fresh each call (one extra request, simple).
     */
    protected function getAccessToken(): string
    {
        $response = Http::asForm()
            ->post(rtrim(config('services.siteminder.auth_url', 'https://auth.siteminder.com/oauth/token'), '/'), [
                'grant_type'    => 'client_credentials',
                'client_id'     => config('services.siteminder.client_id'),
                'client_secret' => config('services.siteminder.client_secret'),
            ]);
        if (!$response->successful()) {
            throw new \RuntimeException('SiteMinder auth failed: HTTP ' . $response->status());
        }
        return $response->json('access_token') ?: throw new \RuntimeException('SiteMinder auth: no token');
    }

    protected function baseUrl(): string
    {
        return rtrim(config('services.siteminder.base_url', 'https://api.siteminder.com/channels/v1'), '/');
    }
}
