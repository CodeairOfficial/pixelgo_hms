<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/**
 * Sprint 5.2 follow-up — restaurant_order_channels CRUD.
 *
 * The migration in 2026_06_07_130000 created the table but never exposed
 * an API. This controller lets vendors:
 *   - list their per-channel contracts (commission_pct, webhook_secret, active flag)
 *   - upsert a channel
 *   - toggle active
 *   - delete a channel config
 *
 * The aggregator reconciliation screen reads from `index` to compute the
 * expected commission for each channel; without this endpoint it falls
 * back to 0% and flags every order as variance.
 *
 * Routes mounted at /api/owner/restaurant/order-channels (registered in
 * routes/api_owner.php alongside the restaurant prefix).
 */
class RestaurantOrderChannelController extends Controller
{
    /** Whitelist must match the migration enum + the webhook receiver. */
    private const ALLOWED = ['direct', 'zomato', 'swiggy', 'dotpe', 'dunzo', 'shadowfax'];

    public function index()
    {
        $ownerId = (int) (getOwnerParentId() ?? auth()->user()->id);

        $rows = DB::table('restaurant_order_channels')
            ->where('owner_id', $ownerId)
            ->orderBy('channel')
            ->get();

        return responseSuccess('success', ['Order channels fetched'], [
            'channels'         => $rows,
            'supported'        => self::ALLOWED,
        ]);
    }

    /**
     * Upsert one channel. The (owner_id, channel) pair is unique per the
     * migration; we explicitly look it up so we can support both create +
     * update with a single payload shape.
     */
    public function upsert(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'channel'        => 'required|string|in:' . implode(',', self::ALLOWED),
            'commission_pct' => 'required|numeric|min:0|max:100',
            'webhook_secret' => 'nullable|string|max:191',
            'is_active'      => 'nullable|boolean',
        ]);
        if ($validator->fails()) {
            return responseError('validation_error', [$validator->errors()->first()]);
        }

        $ownerId = (int) (getOwnerParentId() ?? auth()->user()->id);

        $existing = DB::table('restaurant_order_channels')
            ->where('owner_id', $ownerId)
            ->where('channel', $request->channel)
            ->first();

        $values = [
            'commission_pct' => (float) $request->commission_pct,
            'webhook_secret' => $request->webhook_secret,
            'is_active'      => $request->boolean('is_active', true) ? 1 : 0,
            'updated_at'     => now(),
        ];

        if ($existing) {
            DB::table('restaurant_order_channels')
                ->where('id', $existing->id)
                ->update($values);
            return responseSuccess('success', ['Channel updated.']);
        }

        $values['owner_id']   = $ownerId;
        $values['channel']    = $request->channel;
        $values['created_at'] = now();
        DB::table('restaurant_order_channels')->insert($values);

        return responseSuccess('success', ['Channel added.']);
    }

    public function toggle($id)
    {
        $ownerId = (int) (getOwnerParentId() ?? auth()->user()->id);

        $row = DB::table('restaurant_order_channels')
            ->where('owner_id', $ownerId)
            ->where('id', $id)
            ->first();
        if (!$row) {
            return responseError('validation_error', ['Channel not found.']);
        }

        DB::table('restaurant_order_channels')
            ->where('id', $id)
            ->update([
                'is_active'  => $row->is_active ? 0 : 1,
                'updated_at' => now(),
            ]);

        return responseSuccess('success', ['Channel toggled.']);
    }

    public function destroy($id)
    {
        $ownerId = (int) (getOwnerParentId() ?? auth()->user()->id);
        $deleted = DB::table('restaurant_order_channels')
            ->where('owner_id', $ownerId)
            ->where('id', $id)
            ->delete();
        if (!$deleted) {
            return responseError('validation_error', ['Channel not found.']);
        }
        return responseSuccess('success', ['Channel removed.']);
    }
}
