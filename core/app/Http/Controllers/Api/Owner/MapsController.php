<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\HotelSetting;

class MapsController extends Controller
{
    public function index()
    {
        
        $hotels = HotelSetting::currentOwner()
            ->with('hotel')
            ->orderBy('hotel_id')
            ->select(['hotel_id','latitude','longitude','google_place_id'])
            ->get();
        return responseSuccess('success', ['Data fetched successfully'], ['hotels' => $hotels]);
    }
}
