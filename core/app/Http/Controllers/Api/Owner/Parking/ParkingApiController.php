<?php

namespace App\Http\Controllers\Api\Owner\Parking;

use App\Http\Controllers\Controller;
use App\Models\ParkingZone;
use App\Models\ParkingSlot;
use App\Models\ParkingVehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ParkingApiController extends Controller
{
    // ─── ZONES ─────────────────────────────────────────────────────────

    public function zones()
    {
        $data = ParkingZone::currentOwner()->latest()->paginate(getPaginate());
        return responseSuccess('zones', ['Zones fetched'], ['zones' => $data]);
    }

    public function storeZone(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
        ]);
        if ($validator->fails()) return responseError('validation_error', $validator->errors());

        $item = new ParkingZone();
        $item->owner_id = getOwnerParentId();
        $item->hotel_id = getCurrentHotelId();
        $item->name = $request->name;
        $item->description = $request->description;
        $item->status = $request->status ?? 1;
        $item->save();

        return responseSuccess('zone_created', ['Zone created'], ['zone' => $item]);
    }

    public function updateZone(Request $request, $id)
    {
        $item = ParkingZone::currentOwner()->find($id);
        if (!$item) return responseError('not_found', ['Zone not found'], 404);
        $item->update($request->only(['name', 'description', 'status']));
        return responseSuccess('zone_updated', ['Zone updated'], ['zone' => $item]);
    }

    public function destroyZone($id)
    {
        $item = ParkingZone::currentOwner()->find($id);
        if (!$item) return responseError('not_found', ['Zone not found'], 404);
        $item->delete();
        return responseSuccess('zone_deleted', ['Zone deleted']);
    }

    // ─── SLOTS ─────────────────────────────────────────────────────────

    public function slots()
    {
        $data = ParkingSlot::currentOwner()->latest()->paginate(getPaginate());
        return responseSuccess('slots', ['Slots fetched'], ['slots' => $data]);
    }

    public function storeSlot(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'slot_number' => 'required|string|max:50',
            'zone_id'     => 'required|integer',
        ]);
        if ($validator->fails()) return responseError('validation_error', $validator->errors());

        $item = new ParkingSlot();
        $item->owner_id = getOwnerParentId();
        $item->hotel_id = getCurrentHotelId();
        $item->slot_number = $request->slot_number;
        $item->zone_id = $request->zone_id;
        $item->floor = $request->floor;
        $item->type = $request->type ?? 'standard';
        $item->status = $request->status ?? 1;
        $item->save();

        return responseSuccess('slot_created', ['Slot created'], ['slot' => $item]);
    }

    public function updateSlot(Request $request, $id)
    {
        $item = ParkingSlot::currentOwner()->find($id);
        if (!$item) return responseError('not_found', ['Slot not found'], 404);
        $item->update($request->only(['slot_number', 'zone_id', 'floor', 'type', 'status']));
        return responseSuccess('slot_updated', ['Slot updated'], ['slot' => $item]);
    }

    public function destroySlot($id)
    {
        $item = ParkingSlot::currentOwner()->find($id);
        if (!$item) return responseError('not_found', ['Slot not found'], 404);
        $item->delete();
        return responseSuccess('slot_deleted', ['Slot deleted']);
    }

    // ─── VEHICLES (currently parked) ───────────────────────────────────

    public function vehicles()
    {
        $data = ParkingVehicle::currentOwner()
            ->whereNull('check_out')
            ->latest()
            ->paginate(getPaginate());
        return responseSuccess('vehicles', ['Active vehicles fetched'], ['vehicles' => $data]);
    }

    public function storeVehicle(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'vehicle_number' => 'required|string|max:50',
            'slot_id'        => 'required|integer',
        ]);
        if ($validator->fails()) return responseError('validation_error', $validator->errors());

        $item = new ParkingVehicle();
        $item->owner_id = getOwnerParentId();
        $item->hotel_id = getCurrentHotelId();
        $item->vehicle_number = $request->vehicle_number;
        $item->slot_id = $request->slot_id;
        $item->check_in = now();
        $item->save();

        return responseSuccess('vehicle_parked', ['Vehicle checked in'], ['vehicle' => $item]);
    }

    public function updateVehicle(Request $request, $id)
    {
        $item = ParkingVehicle::currentOwner()->find($id);
        if (!$item) return responseError('not_found', ['Vehicle not found'], 404);
        $item->update($request->only(['vehicle_number', 'slot_id', 'check_out', 'amount']));
        return responseSuccess('vehicle_updated', ['Vehicle updated'], ['vehicle' => $item]);
    }

    // ─── HISTORY (checked out) ─────────────────────────────────────────

    public function history()
    {
        $data = ParkingVehicle::currentOwner()
            ->whereNotNull('check_out')
            ->latest('check_out')
            ->paginate(getPaginate());
        return responseSuccess('history', ['History fetched'], ['history' => $data]);
    }
}
