<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Coupon;

class CouponController extends Controller
{
    public function index(Request $request)
    {
        $ownerId = auth()->guard('owner')->id();
        $coupons = Coupon::where('owner_id', $ownerId)->latest()->paginate(15);

        return response()->json(['success' => true, 'coupons' => $coupons]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:50',
            'discount_type' => 'required|in:percentage,flat',
            'discount_amount' => 'required|numeric|min:0',
            'min_order_amount' => 'nullable|numeric|min:0',
        ]);

        $ownerId = auth()->guard('owner')->id();
        $outletId = session('active_outlet_id');

        $coupon = Coupon::create([
            'owner_id' => $ownerId,
            'outlet_id' => $outletId,
            'code' => strtoupper(trim($request->code)),
            'discount_type' => $request->discount_type,
            'discount_amount' => $request->discount_amount,
            'min_order_amount' => $request->min_order_amount ?? 0,
            'max_discount_amount' => $request->max_discount_amount ?? null,
            'valid_from' => $request->valid_from ?? now(),
            'valid_until' => $request->valid_until ?? null,
            'usage_limit' => $request->usage_limit ?? 0,
            'is_active' => true,
        ]);

        return response()->json(['success' => true, 'coupon' => $coupon]);
    }

    public function toggleActive($id)
    {
        $ownerId = auth()->guard('owner')->id();
        $coupon = Coupon::where('id', $id)->where('owner_id', $ownerId)->firstOrFail();
        $coupon->is_active = !$coupon->is_active;
        $coupon->save();

        return response()->json(['success' => true, 'is_active' => $coupon->is_active]);
    }
}
