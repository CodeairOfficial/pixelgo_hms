<?php

namespace App\Http\Controllers\Api\Owner\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Restaurant\RestaurantOrder;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Restaurant\RestaurantCategory;
use App\Models\Restaurant\RestaurantGroup;

class KitchenController extends Controller
{
    public function index(Request $request)
    {
        
        $categoryId = $request->get('category_id');
        $groupId = $request->get('group_id');
        $orders = RestaurantOrder::with(['items.item', 'items.variant', 'table'])
            ->forCurrentVendor()
            ->where('status', 'in_kitchen')
            ->when($categoryId, function($q) use ($categoryId){
                $q->whereHas('items.item', function($qq) use ($categoryId){
                    $qq->where('category_id', $categoryId);
                });
            })
            ->when($groupId, function($q) use ($groupId){
                $q->whereHas('items.item', function($qq) use ($groupId){
                    $qq->where('group_id', $groupId);
                });
            })
            ->latest()
            ->paginate(getPaginate());
        $categories = RestaurantCategory::currentOwner()->orderBy('name')->get(['id','name']);
        $groups = RestaurantGroup::currentOwner()->orderBy('name')->get(['id','name']);
        $general = gs();
        return responseSuccess('success', ['Data fetched successfully'], ['orders' => $orders, 'general' => $general, 'categories' => $categories, 'groups' => $groups, 'categoryId' => $categoryId, 'groupId' => $groupId]);
    }

    public function complete($id)
    {
        $order = RestaurantOrder::forCurrentVendor()
            ->findOrFail($id);
        DB::transaction(function() use ($order){
            $order->status = 'served';
            $order->served_at = now();
            $order->save();
        });

        try {
            $notificationService = new \App\Services\NotificationService();
            $notificationService->notifyRestaurant(
                $order->owner_id ?? $order->vendor_id,
                'Order Ready to Serve',
                "Order #{$order->id} for Table " . ($order->table->name ?? 'General') . " is now ready."
            );
        } catch (\Exception $e) {
            \Log::error("Kitchen Complete Notification Error: " . $e->getMessage());
        }

        return responseSuccess('success', ['Order marked served.']);
    }

    public function kot($id, Request $request)
    {
        $groupId = $request->get('group_id');
        $order = RestaurantOrder::with(['items.item.group', 'table'])
            ->forCurrentVendor()
            ->findOrFail($id);
        $general = gs();
        return responseSuccess('success', ['Data fetched successfully'], ['order' => $order, 'general' => $general, 'groupId' => $groupId]);
    }

    // Group 9: the old body returned success without touching anything,
    // so the KDS "START PREPARATION / MARK AS READY" taps only ever moved
    // local state. This moves the real ticket through Received -> Prepping
    // -> Ready (kitchen_status column, migration
    // 2026_11_12_000004_group9_kitchen_status). Only orders still in the
    // kitchen can move; serving is the separate complete() endpoint.
    public function updateStatus(\Illuminate\Http\Request $request, $id)
    {
        $request->validate([
            'kitchen_status' => 'required|in:received,prepping,ready',
        ]);

        $order = RestaurantOrder::forCurrentVendor()
            ->where('status', 'in_kitchen')
            ->findOrFail($id);
        $order->kitchen_status = $request->kitchen_status;
        $order->save();

        return responseSuccess('success', ['Kitchen status updated.'], ['order' => $order]);
    }

}