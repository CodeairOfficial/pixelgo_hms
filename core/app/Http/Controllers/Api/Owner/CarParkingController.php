<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\ParkingZone;
use App\Models\ParkingSlot;
use App\Models\ParkingVehicle;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CarParkingController extends Controller
{
    // Zones
    public function zoneIndex(Request $request)
    {
        $q = ParkingZone::currentOwner()->orderByDesc('id');
        if ($request->filled('status')) {
            $q->where('status', $request->status);
        }
        if ($request->filled('q')) {
            $q->where('name', 'like', '%' . $request->q . '%');
        }
        $zones = $q->paginate(getPaginate());
        return responseSuccess('success', ['Data fetched successfully'], ['zones' => $zones]);
    }

    public function zoneStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:0,1'
        ]);

        $zone = new ParkingZone();
        $zone->owner_id = getOwnerParentId();
        $zone->hotel_id = function_exists('getCurrentHotelId') ? getCurrentHotelId() : 0;
        $zone->name = $request->name;
        $zone->description = $request->description;
        $zone->status = $request->status;
        $zone->save();

        return responseSuccess('success', ['Parking Zone added successfully']);
    }

    public function zoneUpdate(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:0,1'
        ]);

        $zone = ParkingZone::currentOwner()->findOrFail($id);
        $zone->name = $request->name;
        $zone->description = $request->description;
        $zone->status = $request->status;
        $zone->save();

        return responseSuccess('success', ['Parking Zone updated successfully']);
    }

    public function zoneDelete($id)
    {
        $zone = ParkingZone::currentOwner()->findOrFail($id);
        if ($zone->slots()->count() > 0) {
            return responseError('validation_error', ['Cannot delete zone with slots']);
        }
        $zone->delete();
        return responseSuccess('success', ['Parking Zone deleted successfully']);
    }

    // Slots
    public function slotIndex(Request $request)
    {
        $q = ParkingSlot::currentOwner()->with('zone')->orderByDesc('id');
        if ($request->filled('status')) {
            $q->where('status', $request->status);
        }
        if ($request->filled('parking_zone_id')) {
            $q->where('parking_zone_id', $request->parking_zone_id);
        }
        if ($request->filled('is_occupied')) {
            $q->where('is_occupied', $request->is_occupied);
        }
        if ($request->filled('vehicle_type')) {
            $q->where('vehicle_type', 'like', '%' . $request->vehicle_type . '%');
        }
        if ($request->filled('q')) {
            $q->where('slot_number', 'like', '%' . $request->q . '%');
        }
        $slots = $q->paginate(getPaginate());
        $zones = ParkingZone::currentOwner()->where('status', 1)->get();
        return responseSuccess('success', ['Data fetched successfully'], ['slots' => $slots, 'zones' => $zones]);
    }

    public function slotStore(Request $request)
    {
        $request->validate([
            'parking_zone_id' => 'required|exists:parking_zones,id',
            'slot_number' => 'required|string|max:50',
            'vehicle_type' => 'required|string|max:50',
            'status' => 'required|in:0,1'
        ]);

        $slot = new ParkingSlot();
        $slot->owner_id = getOwnerParentId();
        $slot->hotel_id = function_exists('getCurrentHotelId') ? getCurrentHotelId() : 0;
        $slot->parking_zone_id = $request->parking_zone_id;
        $slot->slot_number = $request->slot_number;
        $slot->vehicle_type = $request->vehicle_type;
        $slot->status = $request->status;
        $slot->save();

        return responseSuccess('success', ['Parking Slot added successfully']);
    }

    public function slotUpdate(Request $request, $id)
    {
        $request->validate([
            'parking_zone_id' => 'required|exists:parking_zones,id',
            'slot_number' => 'required|string|max:50',
            'vehicle_type' => 'required|string|max:50',
            'status' => 'required|in:0,1'
        ]);

        $slot = ParkingSlot::currentOwner()->findOrFail($id);
        $slot->parking_zone_id = $request->parking_zone_id;
        $slot->slot_number = $request->slot_number;
        $slot->vehicle_type = $request->vehicle_type;
        $slot->status = $request->status;
        $slot->save();

        return responseSuccess('success', ['Parking Slot updated successfully']);
    }

    public function slotDelete($id)
    {
        $slot = ParkingSlot::currentOwner()->findOrFail($id);
        if ($slot->is_occupied) {
            return responseError('validation_error', ['Cannot delete occupied slot']);
        }
        $slot->delete();
        return responseSuccess('success', ['Parking Slot deleted successfully']);
    }

    // Parked Vehicles
    public function vehicleIndex(Request $request)
    {
        $q = ParkingVehicle::currentOwner()->with('slot.zone')->where('status', 1)->orderByDesc('entry_time');
        if ($request->filled('vehicle_number')) {
            $q->where('vehicle_number', 'like', '%' . $request->vehicle_number . '%');
        }
        if ($request->filled('parking_zone_id')) {
            $q->whereHas('slot', function ($slotQ) use ($request) {
                $slotQ->where('parking_zone_id', $request->parking_zone_id);
            });
        }
        $vehicles = $q->paginate(getPaginate());
        $slots = ParkingSlot::currentOwner()->where('status', 1)->where('is_occupied', 0)->get();
        $general = gs();
        return responseSuccess('success', ['Data fetched successfully'], ['vehicles' => $vehicles, 'slots' => $slots, 'general' => $general]);
    }

    public function vehicleEntry(Request $request)
    {
        $request->validate([
            'parking_slot_id' => 'required|exists:parking_slots,id',
            'vehicle_number' => 'required|string|max:50',
            'driver_name' => 'nullable|string|max:255',
            'driver_mobile' => 'nullable|string|max:20',
        ]);

        $slot = ParkingSlot::currentOwner()->find($request->parking_slot_id);
        if (!$slot || $slot->status != 1) {
            return responseError('validation_error', ['Selected slot is inactive']);
        }
        if ($slot->is_occupied) {
            return responseError('validation_error', ['Selected slot is already occupied']);
        }

        $duplicate = ParkingVehicle::currentOwner()
            ->where('status', 1)
            ->where('vehicle_number', $request->vehicle_number)
            ->exists();
        if ($duplicate) {
            return responseError('validation_error', ['Vehicle number already parked']);
        }

        $vehicle = new ParkingVehicle();
        $vehicle->owner_id = getOwnerParentId();
        $vehicle->hotel_id = function_exists('getCurrentHotelId') ? getCurrentHotelId() : 0;
        $vehicle->parking_slot_id = $request->parking_slot_id;
        $vehicle->vehicle_number = $request->vehicle_number;
        $vehicle->driver_name = $request->driver_name;
        $vehicle->driver_mobile = $request->driver_mobile;
        $vehicle->entry_time = now();
        $vehicle->status = 1; // Parked
        $vehicle->save();

        $slot->is_occupied = 1;
        $slot->save();

        return responseSuccess('success', ['Vehicle entry recorded successfully']);
    }

    public function vehicleExit(Request $request, $id)
    {
        $request->validate([
            'fee' => 'required|numeric|min:0'
        ]);

        $vehicle = ParkingVehicle::currentOwner()->findOrFail($id);
        $vehicle->exit_time = now();
        $vehicle->fee = $request->fee;
        $vehicle->status = 0; // Exited
        $vehicle->save();

        $slot = $vehicle->slot;
        $slot->is_occupied = 0;
        $slot->save();

        return responseSuccess('success', ['Vehicle exit recorded successfully']);
    }
    
    public function history(Request $request)
    {
        $q = ParkingVehicle::currentOwner()->with('slot.zone')->where('status', 0)->orderByDesc('exit_time');
        if ($request->filled('vehicle_number')) {
            $q->where('vehicle_number', 'like', '%' . $request->vehicle_number . '%');
        }
        if ($request->filled('parking_zone_id')) {
            $q->whereHas('slot', function ($slotQ) use ($request) {
                $slotQ->where('parking_zone_id', $request->parking_zone_id);
            });
        }
        if ($request->filled('from')) {
            $q->whereDate('exit_time', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $q->whereDate('exit_time', '<=', $request->to);
        }
        $vehicles = $q->paginate(getPaginate());
        return responseSuccess('success', ['Data fetched successfully'], ['vehicles' => $vehicles]);
    }
}
