<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\HotelSetting;

class SocialController extends Controller
{
    public function reviews()
    {
        
        $hotel = HotelSetting::where('owner_id', getOwnerParentId())
            ->where('hotel_id', getCurrentHotelId())
            ->first();
        $placeId = optional($hotel)->google_place_id;
        return responseSuccess('success', ['Data fetched successfully'], ['placeId' => $placeId]);
    }
}
