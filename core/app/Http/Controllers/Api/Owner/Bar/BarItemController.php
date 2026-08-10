<?php

namespace App\Http\Controllers\Api\Owner\Bar;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BarItem;

class BarItemController extends Controller
{
    public function index()
    {
        
        $owner_id = getOwnerParentId() ?? auth()->user()->id;
        $items = BarItem::where('owner_id', $owner_id)->latest()->paginate(getPaginate());
        return responseSuccess('success', ['Data fetched successfully'], ['items' => $items]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'volume_ml' => 'nullable|integer',
            'abv_percent' => 'nullable|numeric'
        ]);

        $item = new BarItem();
        $item->owner_id = getOwnerParentId() ?? auth()->user()->id;
        $item->name = $request->name;
        $item->category = $request->category;
        $item->price = $request->price;
        $item->stock_quantity = $request->stock_quantity;
        $item->volume_ml = $request->volume_ml;
        $item->abv_percent = $request->abv_percent;
        $item->status = $request->status ? 1 : 0;
        $item->save();

        return responseSuccess('success', ['Bar item added successfully.']);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'volume_ml' => 'nullable|integer',
            'abv_percent' => 'nullable|numeric'
        ]);

        $item = BarItem::where('owner_id', getOwnerParentId() ?? auth()->user()->id)->findOrFail($id);
        $item->name = $request->name;
        $item->category = $request->category;
        $item->price = $request->price;
        $item->stock_quantity = $request->stock_quantity;
        $item->volume_ml = $request->volume_ml;
        $item->abv_percent = $request->abv_percent;
        $item->status = $request->status ? 1 : 0;
        $item->save();

        return responseSuccess('success', ['Bar item updated successfully.']);
    }

    public function destroy($id)
    {
        $item = BarItem::where('owner_id', getOwnerParentId() ?? auth()->user()->id)->find($id);
        if (!$item) {
            return responseError('validation_error', ['Bar item not found.']);
        }
        $item->delete();
        return responseSuccess('success', ['Bar item deleted successfully.']);
    }

    public function toggleStatus($id)
    {
        $item = BarItem::where('owner_id', getOwnerParentId() ?? auth()->user()->id)->find($id);
        if (!$item) {
            return responseError('validation_error', ['Bar item not found.']);
        }
        $item->status = $item->status == 1 ? 0 : 1;
        $item->save();
        return responseSuccess('success', ['Status updated.']);
    }
}
