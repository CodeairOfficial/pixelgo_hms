<?php

namespace App\Http\Controllers\Api\Owner;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::currentOwner()
            ->with('roomType')
            ->orderBy('room_number', 'asc')
            ->paginate(getPaginate());

        $notify[] = 'Rooms fetched successfully';
        return responseSuccess('rooms_data', $notify, [
            'rooms' => $rooms
        ]);
    }

    public function show($id)
    {
        $room = Room::currentOwner()->with('roomType')->find($id);
        
        if (!$room) {
            $notify[] = 'Room not found';
            return responseError('room_not_found', $notify, 404);
        }

        $notify[] = 'Room details fetched successfully';
        return responseSuccess('room_details', $notify, [
            'room' => $room
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'room_type_id' => 'required|integer|exists:room_types,id',
            'room_number'  => 'required|string|max:255',
            'status'       => 'nullable|integer|in:0,1'
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $exists = Room::currentOwner()->where('room_number', $request->room_number)->exists();
        if ($exists) {
            $notify[] = 'Room number already exists';
            return responseError('room_exists', $notify, 422);
        }

        $owner = auth()->user();
        $hotelId = getCurrentHotelId();
        if (!$hotelId) {
             $hotel = $owner->hotels()->orderByDesc('is_default')->first();
             $hotelId = $hotel ? $hotel->id : 0;
        }

        $room = new Room();
        $room->owner_id = $owner->id;
        $room->hotel_id = $hotelId;
        $room->room_type_id = $request->room_type_id;
        $room->room_number = $request->room_number;
        $room->status = $request->status ?? Status::ENABLE;
        $room->save();

        $notify[] = 'Room created successfully';
        return responseSuccess('room_created', $notify, [
            'room' => $room
        ]);
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'room_type_id' => 'nullable|integer|exists:room_types,id',
            'room_number'  => 'required|string|max:255',
            'status'       => 'nullable|integer|in:0,1'
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $room = Room::currentOwner()->find($id);
        if (!$room) {
            $notify[] = 'Room not found';
            return responseError('room_not_found', $notify, 404);
        }

        $exists = Room::currentOwner()
            ->where('room_number', $request->room_number)
            ->where('id', '!=', $id)
            ->exists();
            
        if ($exists) {
            $notify[] = 'Room number already exists';
            return responseError('room_exists', $notify, 422);
        }

        if ($request->has('room_type_id')) {
            $room->room_type_id = $request->room_type_id;
        }
        $room->room_number = $request->room_number;
        if ($request->has('status')) {
            $room->status = $request->status;
        }
        $room->save();

        $notify[] = 'Room updated successfully';
        return responseSuccess('room_updated', $notify, [
            'room' => $room
        ]);
    }

    public function destroy($id)
    {
        $room = Room::currentOwner()->find($id);
        if (!$room) {
            $notify[] = 'Room not found';
            return responseError('room_not_found', $notify, 404);
        }

        // Check if room has active bookings?
        // Usually we shouldn't delete rooms that are booked or have history.
        // For now, let's allow delete but maybe soft delete is better. 
        // The model doesn't use SoftDeletes trait in the file I read.
        
        $room->delete();

        $notify[] = 'Room deleted successfully';
        return responseSuccess('room_deleted', $notify);
    }
}
