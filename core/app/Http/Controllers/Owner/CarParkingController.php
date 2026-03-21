<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\ParkingZone;
use App\Models\ParkingSlot;
use App\Models\ParkingVehicle;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CarParkingController extends Controller
{
    // Zones
    public function zoneIndex()
    {
        $pageTitle = 'Parking Zones';
        $zones = ParkingZone::currentOwner()->paginate(getPaginate());
        return view('owner.parking.zones', compact('pageTitle', 'zones'));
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

        $notify[] = ['success', 'Parking Zone added successfully'];
        return back()->withNotify($notify);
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

        $notify[] = ['success', 'Parking Zone updated successfully'];
        return back()->withNotify($notify);
    }

    public function zoneDelete($id)
    {
        $zone = ParkingZone::currentOwner()->findOrFail($id);
        if ($zone->slots()->count() > 0) {
            $notify[] = ['error', 'Cannot delete zone with slots'];
            return back()->withNotify($notify);
        }
        $zone->delete();
        $notify[] = ['success', 'Parking Zone deleted successfully'];
        return back()->withNotify($notify);
    }

    // Slots
    public function slotIndex()
    {
        $pageTitle = 'Parking Slots';
        $slots = ParkingSlot::currentOwner()->with('zone')->paginate(getPaginate());
        $zones = ParkingZone::currentOwner()->where('status', 1)->get();
        return view('owner.parking.slots', compact('pageTitle', 'slots', 'zones'));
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

        $notify[] = ['success', 'Parking Slot added successfully'];
        return back()->withNotify($notify);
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

        $notify[] = ['success', 'Parking Slot updated successfully'];
        return back()->withNotify($notify);
    }

    public function slotDelete($id)
    {
        $slot = ParkingSlot::currentOwner()->findOrFail($id);
        if ($slot->is_occupied) {
            $notify[] = ['error', 'Cannot delete occupied slot'];
            return back()->withNotify($notify);
        }
        $slot->delete();
        $notify[] = ['success', 'Parking Slot deleted successfully'];
        return back()->withNotify($notify);
    }

    // Parked Vehicles
    public function vehicleIndex()
    {
        $pageTitle = 'Parked Vehicles';
        $vehicles = ParkingVehicle::currentOwner()->with('slot.zone')->where('status', 1)->paginate(getPaginate());
        $slots = ParkingSlot::currentOwner()->where('status', 1)->where('is_occupied', 0)->get();
        $general = gs();
        return view('owner.parking.vehicles', compact('pageTitle', 'vehicles', 'slots', 'general'));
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
        if ($slot->is_occupied) {
            $notify[] = ['error', 'Selected slot is already occupied'];
            return back()->withNotify($notify);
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

        $notify[] = ['success', 'Vehicle entry recorded successfully'];
        return back()->withNotify($notify);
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

        $notify[] = ['success', 'Vehicle exit recorded successfully'];
        return back()->withNotify($notify);
    }
    
    public function history()
    {
        $pageTitle = 'Parking History';
        $vehicles = ParkingVehicle::currentOwner()->with('slot.zone')->where('status', 0)->orderByDesc('exit_time')->paginate(getPaginate());
        return view('owner.parking.history', compact('pageTitle', 'vehicles'));
    }
}
