<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\RoomType;
use App\Models\Amenity;
use App\Models\Facility;
use App\Models\RoomTypeImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Constants\Status;

class RoomTypeController extends Controller
{
    public function index()
    {
        $roomTypes = RoomType::currentOwner()
            ->with(['amenities', 'facilities', 'images'])
            ->withCount('rooms')
            ->orderBy('id', 'desc')
            ->paginate(getPaginate());

        $notify[] = 'Room types fetched successfully';
        return responseSuccess('room_types_data', $notify, [
            'room_types' => $roomTypes
        ]);
    }

    public function show($id)
    {
        $roomType = RoomType::currentOwner()->with(['amenities', 'facilities', 'images'])->find($id);
        
        if (!$roomType) {
            $notify[] = 'Room type not found';
            return responseError('room_type_not_found', $notify, 404);
        }

        $notify[] = 'Room type details fetched successfully';
        return responseSuccess('room_type_details', $notify, [
            'room_type' => $roomType
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'          => 'required|string|max:255',
            'total_adult'   => 'required|integer|min:1',
            'total_child'   => 'required|integer|min:0',
            'daily_price'   => 'required|numeric|min:0',
            'amenities'     => 'nullable|array',
            'amenities.*'   => 'integer|exists:amenities,id',
            'facilities'    => 'nullable|array',
            'facilities.*'  => 'integer|exists:facilities,id',
            'beds'          => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $owner = auth()->user();
        
        // Determine hotel_id
        $hotelId = getCurrentHotelId();
        if (!$hotelId) {
             $hotel = $owner->hotels()->orderByDesc('is_default')->first();
             $hotelId = $hotel ? $hotel->id : 0;
        }

        $roomType = new RoomType();
        $roomType->owner_id = $owner->id;
        $roomType->hotel_id = $hotelId;
        $roomType->name = $request->name;
        $roomType->total_adult = $request->total_adult;
        $roomType->total_child = $request->total_child;
        $roomType->daily_price = $request->daily_price;
        $roomType->description = $request->description;
        $roomType->status = Status::ROOM_TYPE_ACTIVE;
        
        // Handle beds (store as JSON)
        if ($request->has('beds')) {
            $roomType->beds = array_values($request->beds);
        }

        $roomType->save();

        if ($request->has('amenities')) {
            $roomType->amenities()->sync($request->amenities);
        }
        
        if ($request->has('facilities')) {
            $roomType->facilities()->sync($request->facilities);
        }

        $notify[] = 'Room type created successfully';
        return responseSuccess('room_type_created', $notify, [
            'room_type' => $roomType
        ]);
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name'          => 'required|string|max:255',
            'total_adult'   => 'required|integer|min:1',
            'total_child'   => 'required|integer|min:0',
            'daily_price'   => 'required|numeric|min:0',
            'amenities'     => 'nullable|array',
            'facilities'    => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $roomType = RoomType::currentOwner()->find($id);
        if (!$roomType) {
            $notify[] = 'Room type not found';
            return responseError('room_type_not_found', $notify, 404);
        }

        $roomType->name = $request->name;
        $roomType->total_adult = $request->total_adult;
        $roomType->total_child = $request->total_child;
        $roomType->daily_price = $request->daily_price;
        if ($request->has('description')) {
            $roomType->description = $request->description;
        }
        
        if ($request->has('beds')) {
            $roomType->beds = array_values($request->beds);
        }

        $roomType->save();

        if ($request->has('amenities')) {
            $roomType->amenities()->sync($request->amenities);
        }

        if ($request->has('facilities')) {
            $roomType->facilities()->sync($request->facilities);
        }

        $notify[] = 'Room type updated successfully';
        return responseSuccess('room_type_updated', $notify, [
            'room_type' => $roomType
        ]);
    }

    public function destroy($id)
    {
        $roomType = RoomType::currentOwner()->withCount('rooms')->find($id);
        if (!$roomType) {
            $notify[] = 'Room type not found';
            return responseError('room_type_not_found', $notify, 404);
        }

        if ($roomType->rooms_count > 0) {
            $notify[] = 'Cannot delete room type with associated rooms';
            return responseError('cannot_delete', $notify, 422);
        }

        $roomType->delete();

        $notify[] = 'Room type deleted successfully';
        return responseSuccess('room_type_deleted', $notify);
    }
}
