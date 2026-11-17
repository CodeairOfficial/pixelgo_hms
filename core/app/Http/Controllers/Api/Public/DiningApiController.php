<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Models\Bar\BarCategory;
use App\Models\Bar\BarTable;
use App\Models\BarItem;
use App\Models\BusinessOutlet;
use App\Models\DiningTableReservation;
use App\Models\OutletSlot;
use App\Models\Restaurant\RestaurantCategory;
use App\Models\Restaurant\RestaurantItem;
use App\Models\Restaurant\RestaurantTable;
use Illuminate\Http\Request;

class DiningApiController extends Controller
{
    /**
     * GET /api/public/restaurants/{outletId}/menu
     * Returns the restaurant categories and active food items.
     */
    public function restaurantMenu($outletId)
    {
        $outlet = BusinessOutlet::find($outletId);
        if (!$outlet) {
            return responseError('not_found', ['Restaurant outlet not found'], 404);
        }

        $categories = RestaurantCategory::where(function ($q) use ($outlet) {
            $q->where('outlet_id', $outlet->id)
              ->orWhere('owner_id', $outlet->owner_id);
        })
        ->orderBy('name')
        ->get(['id', 'name', 'outlet_id']);

        $items = RestaurantItem::where(function ($q) use ($outlet) {
            $q->where('outlet_id', $outlet->id)
              ->orWhere('owner_id', $outlet->owner_id);
        })
        ->where('is_active', 1)
        ->orderBy('name')
        ->get(['id', 'name', 'description', 'price', 'base_price', 'category_id', 'outlet_id', 'has_variants']);

        return responseSuccess('restaurant_menu', ['Menu retrieved successfully'], [
            'outlet' => [
                'id' => $outlet->id,
                'name' => $outlet->name,
                'city' => $outlet->city,
                'address' => $outlet->address,
            ],
            'categories' => $categories,
            'items' => $items,
        ]);
    }

    /**
     * GET /api/public/bars/{outletId}/menu
     * Returns the bar categories and beverage/liquor items.
     */
    public function barMenu($outletId)
    {
        $outlet = BusinessOutlet::find($outletId);
        if (!$outlet) {
            return responseError('not_found', ['Bar outlet not found'], 404);
        }

        $categories = BarCategory::where(function ($q) use ($outlet) {
            $q->where('outlet_id', $outlet->id)
              ->orWhere('owner_id', $outlet->owner_id);
        })
        ->orderBy('name')
        ->get(['id', 'name', 'outlet_id']);

        $items = BarItem::where(function ($q) use ($outlet) {
            $q->where('outlet_id', $outlet->id)
              ->orWhere('owner_id', $outlet->owner_id);
        })
        ->where('status', 1)
        ->orderBy('name')
        ->get(['id', 'name', 'category', 'category_id', 'is_alcohol', 'volume_ml', 'price', 'base_price', 'outlet_id']);

        return responseSuccess('bar_menu', ['Bar menu retrieved successfully'], [
            'outlet' => [
                'id' => $outlet->id,
                'name' => $outlet->name,
                'city' => $outlet->city,
                'address' => $outlet->address,
            ],
            'categories' => $categories,
            'items' => $items,
        ]);
    }

    /**
     * GET /api/public/restaurants/{outletId}/tables
     */
    public function restaurantTables($outletId)
    {
        $outlet = BusinessOutlet::find($outletId);
        if (!$outlet) {
            return responseError('not_found', ['Outlet not found'], 404);
        }

        $tables = RestaurantTable::where(function ($q) use ($outlet) {
            $q->where('outlet_id', $outlet->id)
              ->orWhere('owner_id', $outlet->owner_id);
        })
        ->where('is_active', 1)
        ->orderBy('name')
        ->get(['id', 'name', 'capacity', 'is_occupied', 'outlet_id']);

        return responseSuccess('tables', ['Tables retrieved'], [
            'tables' => $tables,
        ]);
    }

    /**
     * GET /api/public/restaurants/{outletId}/slots?date=YYYY-MM-DD&type=restaurant|bar
     * A3: outlet time slots with remaining seats for the given date.
     */
    public function outletSlots(Request $request, $outletId)
    {
        $outlet = BusinessOutlet::find($outletId);
        if (!$outlet) {
            return responseError('not_found', ['Outlet not found'], 404);
        }

        $type = $request->get('type', $outlet->module === 'bar' ? 'bar' : 'restaurant');
        $date = $request->get('date', now()->toDateString());

        $slots = OutletSlot::where('outlet_id', $outlet->id)
            ->where('reservation_type', $type)
            ->active()
            ->orderBy('slot_start')
            ->get()
            ->map(function ($slot) use ($outlet, $date) {
                $bookedSeats = (int) DiningTableReservation::where('outlet_slot_id', $slot->id)
                    ->where('reservation_date', $date)
                    ->whereIn('status', ['pending', 'confirmed', 'seated'])
                    ->sum('guests_count');
                $remaining = $slot->seats > 0 ? max(0, $slot->seats - $bookedSeats) : null;

                return [
                    'id' => $slot->id,
                    'label' => $slot->label,
                    'slot_start' => $slot->slot_start,
                    'slot_end' => $slot->slot_end,
                    'seats' => (int) $slot->seats,
                    'seats_booked' => $bookedSeats,
                    'seats_remaining' => $remaining,
                    'is_full' => $remaining === 0,
                ];
            });

        return responseSuccess('outlet_slots', ['Slots retrieved'], [
            'outlet_id' => $outlet->id,
            'date' => $date,
            'type' => $type,
            'slots' => $slots,
        ]);
    }

    /**
     * GET /api/public/bars/{outletId}/tables
     */
    public function barTables($outletId)
    {
        $outlet = BusinessOutlet::find($outletId);
        if (!$outlet) {
            return responseError('not_found', ['Outlet not found'], 404);
        }

        $tables = BarTable::where(function ($q) use ($outlet) {
            $q->where('outlet_id', $outlet->id)
              ->orWhere('owner_id', $outlet->owner_id);
        })
        ->where('status', 1)
        ->orderBy('name')
        ->get(['id', 'name', 'capacity', 'outlet_id']);

        return responseSuccess('tables', ['Tables retrieved'], [
            'tables' => $tables,
        ]);
    }
}
