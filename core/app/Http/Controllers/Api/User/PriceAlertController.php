<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Models\PriceAlert;
use App\Services\MarketplaceAnalyticsService;
use App\Services\PriceAlertService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PriceAlertController extends Controller
{
    /**
     * POST /api/v1/user/price-alerts — create from a search.
     * The guest names the outlet (and optionally a room type and dates)
     * and the highest price they will accept; the hourly evaluator
     * notifies them once the price drops to or below the target.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'outlet_id' => 'required|integer|exists:business_outlets,id',
            'room_type_id' => 'nullable|integer|exists:room_types,id',
            'city' => 'nullable|string|max:100',
            'check_in' => 'nullable|date|after_or_equal:today',
            'check_out' => 'nullable|date|after:check_in',
            'target_price' => 'required|numeric|min:1',
        ]);
        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $user = auth('sanctum')->user();

        $existing = PriceAlert::where('user_id', $user->id)
            ->where('outlet_id', $request->outlet_id)
            ->where('room_type_id', $request->room_type_id)
            ->where('status', PriceAlert::STATUS_ACTIVE)
            ->first();
        if ($existing) {
            $existing->update([
                'target_price' => $request->target_price,
                'city' => $request->city,
                'check_in' => $request->check_in,
                'check_out' => $request->check_out,
            ]);
            return responseSuccess('price_alert_updated', ['Price alert updated.'], ['price_alert' => $existing->fresh()]);
        }

        $alert = PriceAlert::create([
            'user_id' => $user->id,
            'outlet_id' => $request->outlet_id,
            'room_type_id' => $request->room_type_id,
            'city' => $request->city,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'target_price' => $request->target_price,
            'last_checked_price' => app(PriceAlertService::class)->currentPrice(new PriceAlert([
                'outlet_id' => $request->outlet_id,
                'room_type_id' => $request->room_type_id,
            ])),
            'status' => PriceAlert::STATUS_ACTIVE,
        ]);

        app(MarketplaceAnalyticsService::class)->record(
            \App\Models\MarketplaceAnalyticsEvent::EVENT_PRICE_ALERT_CREATED,
            (int) $user->id,
            ['outlet_id' => (int) $request->outlet_id, 'target_price' => (float) $request->target_price]
        );

        return responseSuccess('price_alert_created', ['Price alert created. We will notify you when the price drops.'], [
            'price_alert' => $alert,
        ]);
    }

    /** GET /api/v1/user/price-alerts — the guest's alerts. */
    public function index(Request $request)
    {
        $alerts = PriceAlert::where('user_id', auth('sanctum')->id())
            ->with(['outlet:id,name,city', 'roomType:id,name'])
            ->orderByDesc('created_at')
            ->paginate(20);

        return responseSuccess('price_alerts', ['Price alerts retrieved.'], ['price_alerts' => $alerts]);
    }

    /** DELETE /api/v1/user/price-alerts/{id} */
    public function destroy($id)
    {
        $alert = PriceAlert::where('user_id', auth('sanctum')->id())->findOrFail($id);
        $alert->delete();

        return responseSuccess('price_alert_deleted', ['Price alert removed.']);
    }
}
