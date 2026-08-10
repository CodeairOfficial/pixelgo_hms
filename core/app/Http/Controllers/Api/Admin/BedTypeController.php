<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BedType;

class BedTypeController extends Controller
{
    public function index()
    {
        
        $bedTypes = BedType::latest()->paginate(getPaginate());
        return responseSuccess('success', ['Data fetched successfully'], ['bedTypes' => $bedTypes]);
    }

    public function save(Request $request, $id = 0)
    {
        $request->validate([
            'name'        => 'required|string|unique:bed_types,name,' . $id
        ]);

        $exist = BedType::where('id', '!=', $id)->where('name', $request->name)->exists();
        if ($exist) {
            return responseError('validation_error', ['Name already exist']);
        }

        if ($id) {
            $bedType      = BedType::findOrFail($id);
            $notification = 'Bed type updated successfully';
        } else {
            $bedType      = new BedType();
            $notification = 'Bed type added successfully';
        }

        $bedType->name = $request->name;
        $bedType->save();

        return responseSuccess('success', [$notification]);
    }
}
