<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\Owner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HotelController extends Controller
{
    /**
     * Display a listing of hotels
     */
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 15);
        $search = $request->input('search');
        $ownerId = $request->input('owner_id');
        
        $hotels = Hotel::query()
            ->with(['owner', 'city', 'location'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('address', 'like', "%{$search}%");
                });
            })
            ->when($ownerId, function ($query, $ownerId) {
                $query->where('owner_id', $ownerId);
            })
            ->orderBy('id', 'desc')
            ->paginate($perPage);
        
        return responseSuccess('success', 'Hotels fetched successfully', [
            'hotels' => $hotels,
            'pagination' => [
                'total' => $hotels->total(),
                'per_page' => $hotels->perPage(),
                'current_page' => $hotels->currentPage(),
                'last_page' => $hotels->lastPage()
            ]
        ]);
    }

    /**
     * Display specific hotel
     */
    public function show($id)
    {
        $hotel = Hotel::with(['owner', 'city', 'location', 'roomTypes', 'bookings'])->findOrFail($id);
        
        return responseSuccess('success', 'Hotel details fetched successfully', [
            'hotel' => $hotel
        ]);
    }

    /**
     * Store a newly created hotel
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'owner_id' => 'required|exists:owners,id',
            'name' => 'required|string|max:120',
            'address' => 'required|string|max:255',
            'city_id' => 'nullable|exists:cities,id',
            'location_id' => 'nullable|exists:locations,id',
            'star_rating' => 'nullable|integer|min:1|max:5',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors()->first());
        }

        $hotel = new Hotel();
        $hotel->owner_id = $request->owner_id;
        $hotel->name = $request->name;
        $hotel->address = $request->address;
        $hotel->city_id = $request->city_id;
        $hotel->location_id = $request->location_id;
        $hotel->star_rating = $request->star_rating;
        $hotel->description = $request->description;
        $hotel->status = $request->status ?? 1;
        $hotel->save();

        return responseSuccess('success', 'Hotel created successfully', [
            'hotel' => $hotel
        ]);
    }

    /**
     * Update the specified hotel
     */
    public function update(Request $request, $id)
    {
        $hotel = Hotel::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'owner_id' => 'required|exists:owners,id',
            'name' => 'required|string|max:120',
            'address' => 'required|string|max:255',
            'city_id' => 'nullable|exists:cities,id',
            'location_id' => 'nullable|exists:locations,id',
            'star_rating' => 'nullable|integer|min:1|max:5',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors()->first());
        }

        $hotel->owner_id = $request->owner_id;
        $hotel->name = $request->name;
        $hotel->address = $request->address;
        $hotel->city_id = $request->city_id;
        $hotel->location_id = $request->location_id;
        $hotel->star_rating = $request->star_rating;
        $hotel->description = $request->description;
        $hotel->save();

        return responseSuccess('success', 'Hotel updated successfully', [
            'hotel' => $hotel
        ]);
    }

    /**
     * Remove the specified hotel
     */
    public function destroy($id)
    {
        $hotel = Hotel::findOrFail($id);
        
        // Check if hotel has any room types or bookings
        if ($hotel->roomTypes()->count() > 0 || $hotel->bookings()->count() > 0) {
            return responseError('cannot_delete', 'Cannot delete hotel with existing room types or bookings');
        }
        
        $hotel->delete();

        return responseSuccess('success', 'Hotel deleted successfully');
    }

    /**
     * Update hotel status
     */
    public function updateStatus(Request $request, $id)
    {
        $hotel = Hotel::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:0,1'
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors()->first());
        }

        $hotel->status = $request->status;
        $hotel->save();

        return responseSuccess('success', 'Hotel status updated successfully', [
            'hotel' => $hotel
        ]);
    }

    /**
     * Verify hotel
     */
    public function verify(Request $request, $id)
    {
        $hotel = Hotel::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'verification_status' => 'required|in:pending,verified,rejected',
            'verification_remark' => 'nullable|string|max:500'
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors()->first());
        }

        $hotel->verification_status = $request->verification_status;
        $hotel->verification_remark = $request->verification_remark;
        
        if ($request->verification_status == 'verified') {
            $hotel->verified_at = now();
        }
        
        $hotel->save();

        return responseSuccess('success', 'Hotel verification status updated successfully', [
            'hotel' => $hotel
        ]);
    }
}