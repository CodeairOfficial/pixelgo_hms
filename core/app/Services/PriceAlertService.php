<?php

namespace App\Services;

use App\Models\BusinessOutlet;
use App\Models\PriceAlert;
use App\Models\RoomType;
use Illuminate\Support\Facades\Log;

/*
 * A4: price-alert evaluation. Runs from the `price-alerts:evaluate`
 * command (hourly). For each active alert the current lowest price for
 * the outlet (or the specific room type) is compared with the target;
 * when the price drops to or below the target the guest is notified
 * once — in-app via NotificationService::notifyGuestUser, which also
 * pushes to the guest's FCM device tokens — and the alert is marked
 * triggered so it never notifies twice.
 */
class PriceAlertService
{
    public function currentPrice(PriceAlert $alert): ?float
    {
        if ($alert->room_type_id) {
            $roomType = RoomType::find($alert->room_type_id);
            if (!$roomType) {
                return null;
            }
            return (float) ($roomType->daily_price ?: $roomType->base_price ?: 0);
        }

        $outlet = BusinessOutlet::find($alert->outlet_id);
        if (!$outlet) {
            return null;
        }

        $query = RoomType::where('status', 1);
        if ($outlet->hotel_id) {
            $query->where('hotel_id', $outlet->hotel_id);
        } else {
            $query->where('outlet_id', $outlet->id);
        }

        $min = $query->min('daily_price');
        if ($min === null) {
            $min = $query->min('base_price');
        }

        return $min !== null ? (float) $min : null;
    }

    /** Evaluate every active alert. Returns [checked, triggered]. */
    public function evaluateAll(): array
    {
        $checked = 0;
        $triggered = 0;

        foreach (PriceAlert::active()->with(['outlet', 'roomType'])->cursor() as $alert) {
            $checked++;
            try {
                $price = $this->currentPrice($alert);
                $alert->update(['last_checked_price' => $price]);

                if ($price === null || $price <= 0 || $price > (float) $alert->target_price) {
                    continue;
                }

                $this->notify($alert, $price);
                $alert->update(['status' => PriceAlert::STATUS_TRIGGERED, 'notified_at' => now()]);
                $triggered++;
            } catch (\Throwable $e) {
                Log::warning('PriceAlertService: alert #' . $alert->id . ' failed: ' . $e->getMessage());
            }
        }

        return ['checked' => $checked, 'triggered' => $triggered];
    }

    protected function notify(PriceAlert $alert, float $price): void
    {
        $name = $alert->outlet?->name ?? 'your saved property';
        $title = 'Price drop: ' . $name;
        $message = 'The price dropped to Rs ' . number_format($price, 2)
            . ' (your alert was Rs ' . number_format((float) $alert->target_price, 2) . '). Book now before it changes.';

        app(NotificationService::class)->notifyGuestUser((int) $alert->user_id, $title, $message);
    }
}
