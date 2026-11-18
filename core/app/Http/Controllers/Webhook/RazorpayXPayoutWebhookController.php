<?php

namespace App\Http\Controllers\Webhook;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use App\Models\VendorPayout;
use App\Services\RazorpayVerifyService;
use App\Services\RazorpayXPayoutService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * RazorpayX payout webhooks (Phase 3): POST webhook/razorpayx.
 * Separate endpoint and separate secret from the gateway webhook
 * (config razorpay.x_webhook_secret). Verifies X-Razorpay-Signature
 * (HMAC-SHA256 over the raw body) before touching anything.
 *
 * Events are at-least-once and out-of-order: lookup is by payout id,
 * unknown ids are ignored, and RazorpayXPayoutService::
 * applyRemoteStatus() never moves a terminal row backwards (the one
 * exception is processed → reversed). Terminal failures surface
 * loudly via AdminNotification + error log — nothing silently unpaid.
 */
class RazorpayXPayoutWebhookController extends Controller
{
    /** RazorpayX event → Razorpay payout status (payout.updated carries its own status in the entity). */
    private const EVENT_STATUS = [
        'payout.queued' => 'queued',
        'payout.initiated' => 'processing',
        'payout.processed' => 'processed',
        'payout.reversed' => 'reversed',
        'payout.failed' => 'failed',
    ];

    public function handle(Request $request)
    {
        $payload = $request->getContent();
        $signature = $request->header('x-razorpay-signature');
        $secret = (string) config('razorpay.x_webhook_secret', '');

        if ($secret === '') {
            Log::error('RazorpayX Webhook: secret not configured.');
            return response()->json(['status' => 'error', 'message' => 'Webhook secret not configured'], 500);
        }
        if (!$signature) {
            Log::warning('RazorpayX Webhook: missing signature.');
            return response()->json(['status' => 'error', 'message' => 'Invalid signature'], 400);
        }

        try {
            app(RazorpayVerifyService::class)->verifyWebhookSignature($payload, (string) $signature, $secret);
        } catch (\Exception $e) {
            Log::error('RazorpayX Webhook Signature Verification Failed: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => 'Invalid signature'], 400);
        }

        $data = json_decode($payload, true);
        $event = $data['event'] ?? '';
        $entity = $data['payload']['payout']['entity'] ?? [];
        $payoutId = $entity['id'] ?? null;

        if (!$payoutId) {
            Log::warning('RazorpayX Webhook: event without payout id.', ['event' => $event]);
            return response()->json(['status' => 'success', 'message' => 'Event ignored']);
        }

        // payout.updated refreshes UTR/status_details from the entity's
        // own status; every other event maps by name. Anything else
        // (downtime notices, pending/rejected) is acknowledged and ignored.
        if ($event === 'payout.updated') {
            $status = strtolower((string) ($entity['status'] ?? ''));
        } elseif (isset(self::EVENT_STATUS[$event])) {
            $status = self::EVENT_STATUS[$event];
            $entity['status'] = $status;
        } else {
            return response()->json(['status' => 'success', 'message' => 'Event ignored']);
        }

        $row = VendorPayout::where('payout_id', $payoutId)->first();
        if (!$row) {
            Log::warning('RazorpayX Webhook: unknown payout id.', ['event' => $event, 'payout_id' => $payoutId]);
            return response()->json(['status' => 'success', 'message' => 'Event ignored']);
        }

        $wasTerminal = $row->isTerminal();
        $applied = app(RazorpayXPayoutService::class)->applyRemoteStatus($row, $entity);
        if (!$applied) {
            Log::info('RazorpayX Webhook: event ignored for terminal/unknown state.', [
                'event' => $event, 'payout_id' => $payoutId, 'status' => $row->status,
            ]);
            return response()->json(['status' => 'success', 'message' => 'Event ignored']);
        }

        $row->refresh();
        if ($row->isTerminal() && !$wasTerminal && in_array($row->status, [VendorPayout::STATUS_REVERSED, VendorPayout::STATUS_FAILED], true)) {
            Log::error('RazorpayX payout ' . $row->status . ': payout #' . $row->id . ' (' . $payoutId . '), ₹' . $row->amount . ' to owner #' . $row->owner_id . '. ' . ($row->last_error ?? ''));
            try {
                $note = new AdminNotification();
                $note->owner_id = $row->owner_id ?? 0;
                $note->title = 'Vendor payout ' . $row->status . ': payout #' . $row->id . ' (₹' . $row->amount . ') for owner #' . $row->owner_id . '. ' . ($row->last_error ?? '');
                $note->save();
            } catch (\Throwable $e) {
                Log::warning('Could not queue payout-failure admin notification: ' . $e->getMessage());
            }
        }

        return response()->json(['status' => 'success']);
    }
}
