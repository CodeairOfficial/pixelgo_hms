<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\HotelSetting;

class MapsController extends Controller
{
    public function index()
    {
        $pageTitle = 'Maps';
        $hotels = HotelSetting::currentOwner()
            ->with('hotel')
            ->orderBy('hotel_id')
            ->select(['hotel_id','latitude','longitude','google_place_id'])
            ->get();
        return view('owner.integrations.maps', compact('pageTitle','hotels'));
    }
}
