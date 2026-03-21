<?php

namespace App\Http\Controllers\Api\Owner\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Restaurant\RestaurantTable;
use Illuminate\Http\Request;

class RestaurantTableController extends Controller
{
    public function index()
    {
        $tables = RestaurantTable::currentOwner()->with('area')->latest()->paginate(getPaginate());
        return responseSuccess('tables_fetched', ['Tables fetched successfully'], [
            'tables' => $tables
        ]);
    }
}
