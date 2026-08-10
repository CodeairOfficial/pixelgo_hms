<?php

namespace App\Contracts;

/**
 * Sprint 8.1 — OTA channel manager contract.
 *
 * Channel managers (SiteMinder, STAAH, RateGain, eZee Centrix, Djubo) sync
 * room inventory and rates to OTAs (Booking.com, Goibibo, MakeMyTrip,
 * Expedia, Agoda) and pull bookings back. All have the same conceptual API:
 *
 *   1. Push availability (room type, date range, allocation, rate)
 *   2. Push rate per date
 *   3. Pull reservations created on the OTA side
 *
 * Each vendor uses different XML/JSON payloads and auth schemes, but the
 * surface to the rest of the app is the same. Implementations live under
 * `App\Services\ChannelManager\Providers\*` and are pluggable via
 * `ChannelManagerServiceProvider`.
 *
 * Default binding is [[NullChannelManagerProvider]] so unconfigured
 * deployments never crash when calling `app(ChannelManagerProvider::class)`.
 */
interface ChannelManagerProvider
{
    public function name(): string;

    public function isConfigured(): bool;

    /**
     * Push availability for a room type over a date range.
     *
     * @param array $payload {hotel_id, room_type_id, from, to, allocation}
     * @return array {ok: bool, error?: string, response?: array}
     */
    public function pushAvailability(array $payload): array;

    /**
     * Push per-date rate for a room type.
     *
     * @param array $payload {hotel_id, room_type_id, date, rate, currency}
     */
    public function pushRate(array $payload): array;

    /**
     * Fetch reservations created on the OTA side since the given timestamp.
     *
     * @return array {ok: bool, reservations: array, error?: string}
     */
    public function pullReservations(int $hotelId, string $since): array;
}
