<?php

namespace App\Http\Controllers\Owner\Restaurant;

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
        $pageTitle = 'Kitchen Orders';
        $categoryId = $request->get('category_id');
        $groupId = $request->get('group_id');
        $orders = RestaurantOrder::with(['items.item', 'table'])
            ->where(function($q){
                $q->where('owner_id', getOwnerParentId())
                  ->orWhere('vendor_id', getOwnerParentId());
            })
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
        return view('owner.restaurant.kitchen.index', compact('pageTitle', 'orders', 'general', 'categories', 'groups', 'categoryId', 'groupId'));
    }

    public function complete($id)
    {
        $order = RestaurantOrder::where(function($q){
                $q->where('owner_id', getOwnerParentId())
                  ->orWhere('vendor_id', getOwnerParentId());
            })
            ->findOrFail($id);
        DB::transaction(function() use ($order){
            $order->status = 'served';
            $order->served_at = now();
            $order->save();
        });
        $notify[] = ['success', 'Order marked served.'];
        return back()->withNotify($notify);
    }

    public function kot($id, Request $request)
    {
        $pageTitle = 'Kitchen Order Ticket';
        $groupId = $request->get('group_id');
        $order = RestaurantOrder::with(['items.item.group', 'table'])
            ->where(function($q){
                $q->where('owner_id', getOwnerParentId())
                  ->orWhere('vendor_id', getOwnerParentId());
            })
            ->findOrFail($id);
        $general = gs();
        return view('owner.restaurant.kitchen.kot', compact('pageTitle', 'order', 'general', 'groupId'));
    }
}
