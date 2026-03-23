<?php

namespace App\Http\Controllers\Api\Owner;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\ExtraService;
use Illuminate\Http\Request;

class ExtraServiceController extends Controller
{
    public function index()
    {
        
        $extraServices = ExtraService::currentOwner()->latest()->paginate(getPaginate());
        return responseSuccess('success', ['Data fetched successfully'], ['extraServices' => $extraServices]);
    }

    public function save(Request $request, $id = 0)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'cost' => 'required|integer|gt:0'
        ]);

        $exist = ExtraService::currentOwner()->where('id', '!=', $id)->where('name', $request->name)->exists();
        if ($exist) {
            return responseError('validation_error', ['Name already exist']);
        }

        if ($id) {
            $extraService         = ExtraService::currentOwner()->findOrFail($id);
            $notification          = 'Service updated successfully';
        } else {
            $extraService = new ExtraService();
            $extraService->owner_id = getOwnerParentId();
            $notification  = 'Service added successfully';
        }

        $extraService->name = $request->name;
        $extraService->cost = $request->cost;

        $extraService->save();

        return responseSuccess('success', [$notification]);
    }

    public function status($id)
    {
        $extraService = ExtraService::currentOwner()->findOrFail($id);
        $extraService->status = $extraService->status == Status::ENABLE ? Status::DISABLE : Status::ENABLE;
        $extraService->save();

        return responseSuccess('success', ['Status updated successfully']);
    }
}
