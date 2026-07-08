<?php

namespace App\Services\ChannelManager;

use App\Contracts\ChannelManagerProvider;

/**
 * Default channel-manager provider — refuses every call cleanly. Bound by
 * the ChannelManagerServiceProvider when no real OTA connector is wired.
 * Lets the rest of the app call channel-manager methods without crashing on
 * deployments that don't have an OTA contract yet.
 */
class NullChannelManagerProvider implements ChannelManagerProvider
{
    public function name(): string { return 'null'; }

    public function isConfigured(): bool { return false; }

    public function pushAvailability(array $payload): array
    {
        return ['ok' => false, 'error' => 'No OTA channel manager configured.'];
    }

    public function pushRate(array $payload): array
    {
        return ['ok' => false, 'error' => 'No OTA channel manager configured.'];
    }

    public function pullReservations(int $hotelId, string $since): array
    {
        return ['ok' => false, 'reservations' => [], 'error' => 'No OTA channel manager configured.'];
    }
}
