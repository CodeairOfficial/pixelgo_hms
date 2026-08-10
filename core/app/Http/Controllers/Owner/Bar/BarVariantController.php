<?php

namespace App\Http\Controllers\Owner\Bar;

use App\Http\Controllers\Controller;
use App\Models\Bar\BarVariant;
use App\Models\BarItem;
use Illuminate\Http\Request;

class BarVariantController extends Controller
{
    public function index()
    {
        $pageTitle = 'Bar Item Variations';
        $emptyMessage = 'No variants found.';
        $variants = BarVariant::currentOwner()->with('item')->latest()->paginate(getPaginate());
        $items = BarItem::currentOwner()->get();
        return view('owner.bar.variant.index', compact('pageTitle', 'emptyMessage', 'variants', 'items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:bar_items,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0'
        ]);

        $variant = new BarVariant();
        $variant->item_id = $request->item_id;
        $variant->name = $request->name;
        $variant->price = $request->price;
        $variant->owner_id = getOwnerParentId();
        $variant->status = 1;
        $variant->save();

        $notify[] = ['success', 'Variant added successfully'];
        return back()->withNotify($notify);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'item_id' => 'required|exists:bar_items,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0'
        ]);

        $variant = BarVariant::currentOwner()->findOrFail($id);
        $variant->item_id = $request->item_id;
        $variant->name = $request->name;
        $variant->price = $request->price;
        $variant->save();

        $notify[] = ['success', 'Variant updated successfully'];
        return back()->withNotify($notify);
    }

    public function status($id)
    {
        return BarVariant::changeStatus($id);
    }
}
