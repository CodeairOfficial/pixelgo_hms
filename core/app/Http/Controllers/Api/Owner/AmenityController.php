<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\Amenity;
use Illuminate\Http\Request;

class AmenityController extends Controller
{
    public function index()
    {
        $amenities = Amenity::active()->get();
        $notify[] = 'Amenities fetched successfully';
        return responseSuccess('amenities_data', $notify, [
            'amenities' => $amenities
        ]);
    }
}
