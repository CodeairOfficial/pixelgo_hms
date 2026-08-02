<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\PassService;
use App\Models\Pass;

class PassController extends Controller
{
    protected PassService $passService;

    public function __construct(PassService $passService)
    {
        $this->passService = $passService;
    }

    public function index(Request $request)
    {
        $ownerId = auth()->guard('owner')->id();
        $passes = Pass::where('owner_id', $ownerId)
            ->latest()
            ->paginate(15);

        return response()->json(['success' => true, 'passes' => $passes]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'module_type' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'guest_name' => 'nullable|string',
            'guest_phone' => 'nullable|string',
            'ttl_hours' => 'nullable|integer|min:1',
        ]);

        $ownerId = auth()->guard('owner')->id();
        $outletId = session('active_outlet_id');

        $result = $this->passService->createPass([
            'owner_id' => $ownerId,
            'outlet_id' => $outletId,
            'module_type' => $request->module_type,
            'amount' => $request->amount,
            'pass_type' => $request->pass_type ?? 'cover_charge',
            'guest_name' => $request->guest_name,
            'guest_phone' => $request->guest_phone,
            'ttl_hours' => $request->ttl_hours ?? 8,
        ]);

        return response()->json($result);
    }

    public function redeem(Request $request)
    {
        $request->validate([
            'pass_code' => 'required|string',
            'amount' => 'required|numeric|min:0',
        ]);

        $ownerId = auth()->guard('owner')->id();
        $outletId = session('active_outlet_id');

        $result = $this->passService->redeemPass(
            $request->pass_code,
            (float)$request->amount,
            $ownerId,
            $outletId
        );

        return response()->json($result);
    }

    public function extend(Request $request, $id)
    {
        $request->validate([
            'hours' => 'required|integer|min:1|max:48',
        ]);

        $ownerId = auth()->guard('owner')->id();
        $result = $this->passService->extendExpiry((int)$id, (int)$request->hours, $ownerId);

        return response()->json($result);
    }
}
