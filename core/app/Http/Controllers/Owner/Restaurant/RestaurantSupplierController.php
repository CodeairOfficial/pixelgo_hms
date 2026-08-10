<?php

namespace App\Http\Controllers\Owner\Restaurant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RestaurantSupplierController extends Controller
{
    public function index()
    {
        $pageTitle = 'Suppliers';
        $emptyMessage = 'No suppliers found.';
        $suppliers = DB::table('restaurant_suppliers')
            ->where('vendor_id', getOwnerParentId())
            ->when(function_exists('getCurrentOutletId') && getCurrentOutletId() && \Illuminate\Support\Facades\Schema::hasColumn('restaurant_suppliers', 'outlet_id'), function($q){ $q->where('outlet_id', getCurrentOutletId()); })
            ->when(\Illuminate\Support\Facades\Schema::hasColumn('restaurant_suppliers', 'hotel_id'), function($q){ $q->where('hotel_id', getCurrentHotelId()); })
            ->latest()
            ->paginate(getPaginate());
        return view('owner.restaurant.supplier.index', compact('pageTitle', 'emptyMessage', 'suppliers'));
    }

    public function save(Request $request, $id = 0)
    {
        $request->validate([
            'name' => 'required|string|max:120',
            'contact_name' => 'nullable|string|max:120',
            'phone' => 'nullable|string|max:60',
            'email' => 'nullable|email',
            'address' => 'nullable|string',
        ]);

        $data = [
            'vendor_id' => getOwnerParentId(),
            'name' => $request->name,
            'contact_name' => $request->contact_name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
        ];

        if (\Illuminate\Support\Facades\Schema::hasColumn('restaurant_suppliers', 'owner_id')) {
            $data['owner_id'] = getOwnerParentId();
        }

        if (\Illuminate\Support\Facades\Schema::hasColumn('restaurant_suppliers', 'outlet_id')) {
            $data['outlet_id'] = getCurrentOutletId() ?: null;
        }

        if (\Illuminate\Support\Facades\Schema::hasColumn('restaurant_suppliers', 'hotel_id')) {
            $data['hotel_id'] = getCurrentHotelId();
        }

        if ($id) {
            DB::table('restaurant_suppliers')
                ->where('id', $id)
                ->where('vendor_id', getOwnerParentId())
                ->update($data);
            $notify[] = ['success', 'Supplier updated'];
        } else {
            $data['is_active'] = 1;
            try {
                DB::table('restaurant_suppliers')->insert($data);
            } catch (\Illuminate\Database\QueryException $qe) {
                if (str_contains($qe->getMessage(), "Duplicate entry '0' for key 'PRIMARY'")) {
                    $nextId = (int) (DB::table('restaurant_suppliers')->max('id') ?? 0) + 1;
                    $data['id'] = $nextId > 0 ? $nextId : 1;
                    DB::table('restaurant_suppliers')->insert($data);
                } else {
                    throw $qe;
                }
            }
            $notify[] = ['success', 'Supplier added'];
        }

        return back()->withNotify($notify);
    }

    

    public function status($id)
    {
        $supplier = DB::table('restaurant_suppliers')->where('id', $id)->where('vendor_id', getOwnerParentId())->first();
        abort_unless($supplier, 404);
        DB::table('restaurant_suppliers')->where('id', $id)->update(['is_active' => $supplier->is_active ? 0 : 1]);
        $notify[] = ['success', 'Supplier status updated'];
        return back()->withNotify($notify);
    }

    public function delete($id)
    {
        DB::table('restaurant_suppliers')->where('id', $id)->where('vendor_id', getOwnerParentId())->delete();
        $notify[] = ['success', 'Supplier deleted'];
        return back()->withNotify($notify);
    }
}
