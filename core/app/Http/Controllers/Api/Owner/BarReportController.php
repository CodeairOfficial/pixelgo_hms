<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BarReportController extends Controller
{
    public function dailySales()
    {
        return response()->json([
            'status' => 'success',
            'message' => 'Bar daily sales report retrieved',
            'data' => [
                'totals' => [],
                'sales' => []
            ]
        ]);
    }

    public function topItems()
    {
        return response()->json([
            'status' => 'success',
            'message' => 'Bar top items report retrieved',
            'data' => [
                'items' => []
            ]
        ]);
    }

    public function inventoryConsumption()
    {
        return response()->json([
            'status' => 'success',
            'message' => 'Bar inventory consumption report retrieved',
            'data' => [
                'consumption' => []
            ]
        ]);
    }
}
