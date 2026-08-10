<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    public function index()
    {
        $facilities = Facility::active()->get();
        $notify[] = 'Facilities fetched successfully';
        return responseSuccess('facilities_data', $notify, [
            'facilities' => $facilities
        ]);
    }
}
