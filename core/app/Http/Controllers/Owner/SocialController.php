<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\HotelSetting;

class SocialController extends Controller
{
    public function reviews()
    {
        $pageTitle = 'Reviews';
        $hotel = HotelSetting::where('owner_id', getOwnerParentId())
            ->where('hotel_id', getCurrentHotelId())
            ->first();
        $placeId = optional($hotel)->google_place_id;
        return view('owner.integrations.reviews', compact('pageTitle', 'placeId'));
    }
}
