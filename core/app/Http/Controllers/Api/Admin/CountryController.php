<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    public function all()
    {
        
        $countries = Country::query();
        if (request()->search) {
            $search = request()->search;
            $countries = $countries->where('name', 'like', "%$search%");
        }

        $countries = $countries->latest()->withCount('cities as total_city')->paginate(getPaginate());
        return responseSuccess('success', ['Data fetched successfully'], ['countries' => $countries]);
    }

    public function add(Request $request, $id = 0)
    {
        $request->validate([
            'name' => 'required|unique:countries,name,' . $id,
            'code' =>  ['required', 'regex:/^[A-Z]{2,3}$/', 'unique:countries,code,' . $id],
            'dial_code' => ['required', 'regex:/^(\+\d+|\d+)$/', 'unique:countries,dial_code,' . $id]
        ]);

        if ($id) {
            $country = Country::findOrFail($id);
            $message = 'Country updated successfully';
        } else {
            $country = new Country;
            $message = 'Country added successfully';
        }

        // Handle country name from autocomplete or manual input
        $countryName = $request->name;
        
        // If using autocomplete, the name comes from Google Maps selection
        // Code and dial_code are auto-populated by JavaScript
        $country->name = $countryName;
        $country->code = strtoupper($request->code); // Ensure uppercase
        $country->dial_code = $request->dial_code;
        $country->save();

        return responseSuccess('success', [$message]);
    }

    public function updateStatus($id)
    {
        return Country::changeStatus($id);
    }
}
