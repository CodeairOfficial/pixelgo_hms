<?php

namespace App\Http\Controllers\Owner\Bar;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BarItem;

class BarItemController extends Controller
{
    public function index()
    {
        $pageTitle = 'Bar Inventory';
        $owner_id = getOwnerParentId() ?? authOwner()->id;
        $items = BarItem::where('owner_id', $owner_id)->with('category')->latest()->paginate(getPaginate());
        $categories = \App\Models\Bar\BarCategory::currentOwner()->where('status', 1)->get();
        return view('owner.bar.items.index', compact('pageTitle', 'items', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:bar_categories,id',
            'price' => 'required|numeric|min:0',
            'stock_qty' => 'required|integer|min:0',
            'volume_ml' => 'nullable|integer',
            'abv_percent' => 'nullable|numeric'
        ]);

        $item = new BarItem();
        $item->owner_id = getOwnerParentId() ?? authOwner()->id;
        $item->name = $request->name;
        $item->category_id = $request->category_id;
        $item->is_alcohol = $request->is_alcohol ? 1 : 0;
        $item->price = $request->price;
        $item->stock_qty = $request->stock_qty;
        $item->volume_ml = $request->volume_ml;
        $item->abv_percent = $request->abv_percent;
        $item->status = $request->status ? 1 : 0;
        $item->save();

        $notify[] = ['success', 'Bar item added successfully.'];
        return back()->withNotify($notify);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:bar_categories,id',
            'price' => 'required|numeric|min:0',
            'stock_qty' => 'required|integer|min:0',
            'volume_ml' => 'nullable|integer',
            'abv_percent' => 'nullable|numeric'
        ]);

        $item = BarItem::where('owner_id', getOwnerParentId() ?? authOwner()->id)->findOrFail($id);
        $item->name = $request->name;
        $item->category_id = $request->category_id;
        $item->is_alcohol = $request->is_alcohol ? 1 : 0;
        $item->price = $request->price;
        $item->stock_qty = $request->stock_qty;
        $item->volume_ml = $request->volume_ml;
        $item->abv_percent = $request->abv_percent;
        $item->status = $request->status ? 1 : 0;
        $item->save();

        $notify[] = ['success', 'Bar item updated successfully.'];
        return back()->withNotify($notify);
    }
}
