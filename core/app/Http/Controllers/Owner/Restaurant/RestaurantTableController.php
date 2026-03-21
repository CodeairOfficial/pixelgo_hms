<?php

namespace App\Http\Controllers\Owner\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Restaurant\RestaurantTable;
use App\Models\Restaurant\RestaurantArea;
use Illuminate\Http\Request;

class RestaurantTableController extends Controller
{
    public function index()
    {
        $pageTitle = 'Restaurant Tables';
        $emptyMessage = 'No tables found.';
        $tables = RestaurantTable::currentOwner()->with('area')->orderByRaw('LENGTH(name) ASC, name ASC')->paginate(getPaginate());
        $areas = RestaurantArea::currentOwner()->get();
        return view('owner.restaurant.table.index', compact('pageTitle', 'emptyMessage', 'tables', 'areas'));
    }

    public function save(Request $request, $id = 0)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'area_id' => 'required|exists:restaurant_areas,id',
            'capacity' => 'required|integer|min:1',
        ]);

        $table = $id ? RestaurantTable::findOrFail($id) : new RestaurantTable();
        if (!$id) {
            $table->vendor_id = getOwnerParentId();
            if (property_exists($table, 'owner_id') || \Illuminate\Support\Facades\Schema::hasColumn($table->getTable(), 'owner_id')) {
                $table->owner_id = getOwnerParentId();
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn($table->getTable(), 'hotel_id')) { $table->hotel_id = getCurrentHotelId(); }
        }
        $table->name = $request->name;
        $table->area_id = $request->area_id;
        $table->capacity = $request->capacity;
        $table->save();

        $notify[] = ['success', 'Table has been saved.'];
        return back()->withNotify($notify);
    }

    public function generate(Request $request)
    {
        $request->validate([
            'number_of_tables' => 'required|integer|min:1',
            'capacity' => 'required|integer|min:1',
        ]);

        $vendorId = getOwnerParentId();
        $hotelId = getCurrentHotelId();
        $count = 0;
        $numberOfTables = $request->number_of_tables;
        $capacity = $request->capacity;

        // Find the highest table number currently
        $maxTableNumber = 0;
        $existingTables = RestaurantTable::where('vendor_id', $vendorId)
            ->when($hotelId, function ($q) use ($hotelId) {
                $q->where('hotel_id', $hotelId);
            })
            ->get();
            
        foreach ($existingTables as $t) {
             if (preg_match('/Table (\d+)/', $t->name, $matches)) {
                 $num = (int)$matches[1];
                 if ($num > $maxTableNumber) {
                     $maxTableNumber = $num;
                 }
             }
        }

        // Get default area
        $area = RestaurantArea::where('vendor_id', $vendorId)
                ->when($hotelId, function ($q) use ($hotelId) {
                $q->where('hotel_id', $hotelId);
            })->first();
        $areaId = $area ? $area->id : 0; // 0 might fail foreign key check if not nullable, but save validation requires area_id. 
        // We should check if area exists. If not, maybe create one? Or just require at least one area.
        // If no area exists, we cannot create tables if area_id is required.
        // Let's check the save validation: 'area_id' => 'required|exists:restaurant_areas,id'
        // So we must have an area.
        
        if (!$area) {
             $notify[] = ['error', 'Please create at least one area first.'];
             return back()->withNotify($notify);
        }

        for ($i = 1; $i <= $numberOfTables; $i++) {
            $tableNumber = $maxTableNumber + $i;
            $tableName = "Table " . $tableNumber;
            
            $table = new RestaurantTable();
            $table->vendor_id = $vendorId;
            if (property_exists($table, 'owner_id') || \Illuminate\Support\Facades\Schema::hasColumn($table->getTable(), 'owner_id')) {
                $table->owner_id = $vendorId;
            }
            if ($hotelId && \Illuminate\Support\Facades\Schema::hasColumn($table->getTable(), 'hotel_id')) { 
                $table->hotel_id = $hotelId; 
            }
            $table->name = $tableName;
            $table->capacity = $capacity;
            $table->area_id = $area->id;
            $table->is_active = 1;
            $table->save();
            $count++;
        }

        $notify[] = ['success', "$count tables generated successfully."];
        return back()->withNotify($notify);
    }

    public function status($id)
    {
        $table = RestaurantTable::currentOwner()->findOrFail($id);
        $table->is_active = !$table->is_active;
        $table->save();

        $notify[] = ['success', 'Status has been updated.'];
        return back()->withNotify($notify);
    }

    public function delete($id)
    {
        $table = RestaurantTable::currentOwner()->findOrFail($id);
        $table->delete();

        $notify[] = ['success', 'Table has been deleted.'];
        return back()->withNotify($notify);
    }
}
