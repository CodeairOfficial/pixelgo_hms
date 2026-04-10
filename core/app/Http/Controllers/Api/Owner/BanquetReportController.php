<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BanquetReportController extends Controller
{
    public function bookings()
    {
        return response()->json([
            'status' => 'success',
            'message' => 'Banquet booking reports retrieved',
            'data' => [
                'bookings' => []
            ]
        ]);
    }

    public function revenue()
    {
        return response()->json([
            'status' => 'success',
            'message' => 'Banquet revenue reports retrieved',
            'data' => [
                'revenue' => []
            ]
        ]);
    }
}
