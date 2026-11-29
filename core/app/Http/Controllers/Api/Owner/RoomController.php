<?php

namespace App\Http\Controllers\Api\Owner;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomType;
use App\Services\OfflineSyncService;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index()
    {
        
        $roomTypes = RoomType::currentOwner()->get();
        $rooms     = Room::currentOwner()->searchable(['room_number', 'roomType:name'])->filter(['room_type_id'])->orderBy('room_number');

        if (request()->status == Status::ENABLE || request()->status == Status::DISABLE) {
            $rooms = $rooms->filter(['status']);
        }

        $rooms =  $rooms->with('roomType.images')->orderBy('room_number', 'asc')->paginate(getPaginate());
        return responseSuccess('success', ['Data fetched successfully'], ['rooms' => $rooms, 'roomTypes' => $roomTypes]);
    }

    public function status(Request $request, $id)
    {
        $room = Room::currentOwner()->findOrFail($id);
        // C1: room-status is last-write-wins; a replayed offline toggle
        // under the same key must not flip the room twice.
        $idempotencyKey = (string) $request->input('idempotency_key', '');
        $ownerId = (int) (auth('sanctum')->user()->id ?? getOwnerParentId());
        if ($idempotencyKey !== '' && OfflineSyncService::priorResult($ownerId, $idempotencyKey)) {
            return responseSuccess('duplicate', ['Room status already applied under this key'], ['duplicate' => true, 'status' => $room->status]);
        }
        $room->status = $room->status == Status::ENABLE ? Status::DISABLE : Status::ENABLE;
        $room->save();
        if ($idempotencyKey !== '') {
            OfflineSyncService::record($ownerId, $idempotencyKey, 'room_status', '/room/status/' . $id, ['status' => $room->status], 'applied');
        }

        return responseSuccess('success', ['Status updated successfully']);
    }

    public function addRoom(Request $request, $id = 0)
    {
        $roomFiled=$id ? 'room_number' : 'room_numbers';

        $request->validate([
            'room_type_id' => 'required|exists:room_types,id',
            "$roomFiled"   => 'required'
        ]);

        if ($id) {
            $existsRoom = Room::currentOwner()->where('room_number', $request->room_number)->where('id', '!=', $id)->exists();
        } else {
            $existsRoom = Room::currentOwner()->whereIn('room_number', $request->room_numbers)->count();
        }

        if($existsRoom){
            return responseError('validation_error', ["The requested room number already exists"]);
        }

        if ($id) {
            $room = Room::currentOwner()->findOrFail($id);
            $room->room_type_id = $request->room_type_id;
            $room->room_number  = $request->room_number;
            $room->save();
            $message = 'Room updated successfully';
        } else {
            foreach ($request->room_numbers as $roomNumber) {
                $room = new Room;
                $room->owner_id = getOwnerParentId();
                $room->hotel_id = getCurrentHotelId();
                $room->room_type_id = $request->room_type_id;
                $room->room_number = $roomNumber;
                $room->save();
            }

            $message = 'Room added successfully';
        }

        return responseSuccess('success', [$message]);
    }
}
