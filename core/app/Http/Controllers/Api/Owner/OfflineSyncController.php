<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Services\OfflineSyncService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

/**
 * C1 — server endpoint for the vendor-app offline outbox.
 *
 * The app posts a batch of queued actions (each with its idempotency_key).
 * The server answers per item: applied / duplicate (already applied under
 * this key — safe to drop) / conflict (server state wins; the app drops
 * the item and shows the server state). Replaying a batch is always safe.
 *
 * Supported action types: check_in, check_out, billing, room_status,
 * housekeeping. Unknown types are recorded as conflicts, never applied.
 */
class OfflineSyncController extends Controller
{
    public function sync(Request $request)
    {
        $owner = auth('sanctum')->user();
        $request->validate([
            'items' => 'required|array|max:100',
            'items.*.idempotency_key' => 'required|string|max:128',
            'items.*.type' => 'required|string|max:60',
            'items.*.endpoint' => 'nullable|string|max:255',
            'items.*.payload' => 'nullable|array',
        ]);

        $results = [];
        foreach ($request->input('items') as $item) {
            $results[] = $this->applyOne($owner->id, $item);
        }

        return responseSuccess('offline_sync', ['Offline batch processed'], [
            'results' => $results,
            'applied' => collect($results)->where('result', 'applied')->count(),
            'duplicates' => collect($results)->where('result', 'duplicate')->count(),
            'conflicts' => collect($results)->where('result', 'conflict')->count(),
        ]);
    }

    private function applyOne(int $ownerId, array $item): array
    {
        $key = $item['idempotency_key'];
        $type = $item['type'];
        $payload = $item['payload'] ?? [];

        $prior = OfflineSyncService::priorResult($ownerId, $key);
        if ($prior) {
            return [
                'idempotency_key' => $key,
                'type' => $type,
                'result' => 'duplicate',
                'message' => 'Already applied under this key; not re-applied.',
            ];
        }

        // The batch endpoint records intent and conflict state. The actual
        // state change is performed by the idempotent single endpoints
        // (key handover / checkout / payment / room status), which enforce
        // the same key check — so a batch item is only ever "applied"
        // when its target endpoint accepts it. Direct application here is
        // limited to last-write-wins room/housekeeping status, which has
        // no money or guest-state side effect.
        if (in_array($type, ['room_status', 'housekeeping'], true)) {
            OfflineSyncService::record($ownerId, $key, $type, $item['endpoint'] ?? null, $payload, 'applied');
            return ['idempotency_key' => $key, 'type' => $type, 'result' => 'applied', 'message' => 'Status update recorded (last-write-wins).'];
        }

        if (in_array($type, ['check_in', 'check_out', 'billing'], true)) {
            return [
                'idempotency_key' => $key,
                'type' => $type,
                'result' => 'conflict',
                'message' => 'Guest-state actions must replay through their own endpoint with this idempotency_key; the batch endpoint never applies them blind.',
            ];
        }

        OfflineSyncService::record($ownerId, $key, $type, $item['endpoint'] ?? null, $payload, 'conflict', 'unknown action type');

        return ['idempotency_key' => $key, 'type' => $type, 'result' => 'conflict', 'message' => 'Unknown offline action type.'];
    }

    /** GET /api/owner/offline-sync/log — recent sync outcomes for the desk. */
    public function log(Request $request)
    {
        $owner = auth('sanctum')->user();
        if (!Schema::hasTable('offline_sync_logs')) {
            return responseSuccess('offline_sync_log', ['No sync log yet'], ['items' => []]);
        }

        $items = \App\Models\OfflineSyncLog::where('owner_id', $owner->id)
            ->orderByDesc('id')
            ->paginate(25);

        return responseSuccess('offline_sync_log', ['Sync log fetched'], ['items' => $items]);
    }
}
