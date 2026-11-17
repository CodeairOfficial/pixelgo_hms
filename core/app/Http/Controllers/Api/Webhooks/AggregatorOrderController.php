<?php

namespace App\Http\Controllers\Api\Webhooks;

use App\Http\Controllers\Controller;
use App\Models\RestaurantOrderChannel;
use App\Models\Restaurant\RestaurantOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Sprint 5.2 — Zomato / Swiggy / DotPe webhook receiver.
 *
 * Each aggregator hits a different sub-path so the vendor's webhook config
 * stays one URL per channel. The signature header is HMAC-SHA256 of the
 * raw body with the per-channel `webhook_secret` set in
 * `restaurant_order_channels`. A channel with no secret configured is
 * refused outright — an empty secret never means "no check".
 *
 * Payload shape varies per aggregator — we extract the fields we care about
 * (external order id, gross, commission, payout, customer name) into the
 * restaurant_orders row tagged with the channel. The full body is persisted
 * to `channel_payload` so reconciliation reports can audit any field later.
 *
 * Routes wired in `routes/api.php`:
 *   POST /api/webhooks/orders/{channel}/{ownerId}
 *
 * No auth middleware on these (it's signature-verified instead).
 */
class AggregatorOrderController extends Controller
{
    private const SUPPORTED = ['zomato', 'swiggy', 'dotpe', 'dunzo', 'shadowfax'];

    public function ingest(Request $request, string $channel, int $ownerId)
    {
        $channel = strtolower($channel);
        if (!in_array($channel, self::SUPPORTED, true)) {
            return response()->json(['error' => 'Unknown channel'], 404);
        }

        // Read through the model so webhook_secret decrypts via its
        // `encrypted` cast (was a raw DB::table read of plaintext).
        $config = RestaurantOrderChannel::where('owner_id', $ownerId)
            ->where('channel', $channel)
            ->where('is_active', 1)
            ->first();

        if (!$config) {
            // No config = vendor hasn't enabled this channel; reject so the
            // aggregator stops retrying.
            return response()->json(['error' => 'Channel not configured'], 400);
        }

        // Phase 1 defect (e): an empty channel secret used to mean "no
        // signature check at all", so any unsigned body was accepted.
        // A channel with no secret configured is refused outright.
        if (empty($config->webhook_secret)) {
            Log::warning("Aggregator webhook refused: no secret configured: channel=$channel owner=$ownerId");
            return response()->json(['error' => 'Webhook secret not configured'], 401);
        }
        if (!$this->signatureValid($request, $config->webhook_secret)) {
            Log::warning("Aggregator webhook signature mismatch: channel=$channel owner=$ownerId");
            return response()->json(['error' => 'Bad signature'], 401);
        }

        $payload = $request->all();

        // Extractor map per channel — tolerant of slightly different shapes
        // across aggregators. Falls back to scanning the payload root.
        $extracted = $this->extractFields($channel, $payload);

        try {
            $order = RestaurantOrder::create([
                'vendor_id'           => $ownerId,
                'mode'                => 'takeaway', // online orders aren't dine-in
                'source_channel'      => $channel,
                'channel_order_id'    => $extracted['order_id'],
                'channel_commission'  => $extracted['commission'],
                'channel_payout'      => $extracted['payout'],
                'channel_payload'     => $payload,
                'guest_name_snapshot' => $extracted['customer_name'],
                'subtotal'            => $extracted['gross'],
                'grand_total'         => $extracted['gross'],
                'status'              => 'open',
                'payment_method'      => 'online',
            ]);
        } catch (\Throwable $e) {
            Log::error("Aggregator webhook insert failed: $channel/$ownerId — " . $e->getMessage());
            return response()->json(['error' => 'Insert failed'], 500);
        }

        return response()->json([
            'status'   => 'received',
            'order_id' => $order->id,
        ]);
    }

    protected function signatureValid(Request $request, string $secret): bool
    {
        $supplied = $request->header('X-Aggregator-Signature')
            ?? $request->header('X-Webhook-Signature')
            ?? '';
        if (!$supplied) {
            return false;
        }
        $computed = hash_hmac('sha256', $request->getContent(), $secret);
        return hash_equals($computed, $supplied);
    }

    /**
     * Per-channel field extraction. Returns a uniform shape:
     *   ['order_id', 'commission', 'payout', 'gross', 'customer_name']
     *
     * Aggregator schemas are not contractually fixed across versions, so
     * each extractor defaults safely when a field is missing.
     */
    protected function extractFields(string $channel, array $payload): array
    {
        $out = [
            'order_id'      => null,
            'commission'    => 0.0,
            'payout'        => 0.0,
            'gross'         => 0.0,
            'customer_name' => null,
        ];

        switch ($channel) {
            case 'zomato':
                $out['order_id']      = $payload['order']['order_id'] ?? $payload['order_id'] ?? null;
                $out['gross']         = (float) ($payload['order']['total_cost'] ?? $payload['total'] ?? 0);
                $out['commission']    = (float) ($payload['order']['zomato_commission'] ?? $payload['commission'] ?? 0);
                $out['payout']        = (float) ($payload['order']['merchant_payout'] ?? max(0, $out['gross'] - $out['commission']));
                $out['customer_name'] = $payload['customer']['name'] ?? null;
                break;
            case 'swiggy':
                $out['order_id']      = $payload['order_id'] ?? $payload['orderId'] ?? null;
                $out['gross']         = (float) ($payload['order_total'] ?? $payload['totalAmount'] ?? 0);
                $out['commission']    = (float) ($payload['swiggy_commission'] ?? $payload['commission'] ?? 0);
                $out['payout']        = (float) ($payload['restaurant_payout'] ?? max(0, $out['gross'] - $out['commission']));
                $out['customer_name'] = $payload['customer_name'] ?? null;
                break;
            case 'dotpe':
            case 'dunzo':
            case 'shadowfax':
            default:
                $out['order_id']      = $payload['external_order_id'] ?? $payload['order_id'] ?? null;
                $out['gross']         = (float) ($payload['gross'] ?? $payload['total'] ?? 0);
                $out['commission']    = (float) ($payload['commission'] ?? 0);
                $out['payout']        = (float) ($payload['payout'] ?? max(0, $out['gross'] - $out['commission']));
                $out['customer_name'] = $payload['customer_name'] ?? $payload['customer']['name'] ?? null;
                break;
        }

        return $out;
    }
}
