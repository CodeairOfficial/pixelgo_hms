<?php

namespace App\Http\Controllers\Api\Owner\Bar;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BarItem;
use Illuminate\Support\Facades\Validator;

class BarItemController extends Controller
{
    public function index()
    {
        $owner_id = auth()->user()->id;
        $items = BarItem::where('owner_id', $owner_id)->latest()->get();
        
        return responseSuccess('bar_items_data', ['Bar items fetched successfully'], $items);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'volume_ml' => 'nullable|integer',
            'abv_percent' => 'nullable|numeric'
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors()->all(), 422);
        }

        $item = new BarItem();
        $item->owner_id = auth()->user()->id;
        $item->name = $request->name;
        $item->category = $request->category;
        $item->price = $request->price;
        $item->stock_quantity = $request->stock_quantity;
        $item->volume_ml = $request->volume_ml;
        $item->abv_percent = $request->abv_percent;
        $item->status = 1;
        $item->save();

        return responseSuccess('bar_item_created', ['Bar item created successfully'], $item);
    }
}
