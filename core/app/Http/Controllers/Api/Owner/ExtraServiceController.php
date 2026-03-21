<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\ExtraService;
use Illuminate\Http\Request;

class ExtraServiceController extends Controller
{
    public function index()
    {
        $services = ExtraService::orderBy('id', 'desc')->paginate(getPaginate());

        return responseSuccess('extra_services', ['Extra services fetched'], [
            'services' => $services
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'cost'        => 'required|numeric|min:0',
            'description' => 'nullable|string|max:500',
        ]);

        $service = $request->id ? ExtraService::findOrFail($request->id) : new ExtraService();
        $service->name        = $request->name;
        $service->cost        = $request->cost;
        $service->description = $request->description;
        $service->save();

        return responseSuccess('service_saved', ['Service saved successfully'], [
            'service' => $service
        ]);
    }

    public function toggleStatus($id)
    {
        $service = ExtraService::findOrFail($id);
        $service->status = $service->status == 1 ? 0 : 1;
        $service->save();

        return responseSuccess('service_status_updated', ['Service status updated'], [
            'service' => $service
        ]);
    }
}
