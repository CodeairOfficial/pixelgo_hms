<?php

namespace App\Http\Controllers\VendorWebsite;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pass;

class PassViewController extends Controller
{
    public function show($token)
    {
        $pass = Pass::where('token_hash', $token)->firstOrFail();

        if ($pass->valid_until && now()->gt($pass->valid_until) && !$pass->is_expired) {
            $pass->update(['is_expired' => true]);
        }

        return response()->json([
            'pass_code' => $pass->pass_code,
            'pass_type' => $pass->pass_type,
            'guest_name' => $pass->guest_name,
            'original_balance' => (float)$pass->original_balance,
            'remaining_balance' => (float)$pass->remaining_balance,
            'valid_until' => $pass->valid_until ? $pass->valid_until->toIso8601String() : null,
            'is_expired' => (bool)$pass->is_expired,
            'status' => $pass->is_expired ? 'EXPIRED' : 'ACTIVE',
        ]);
    }
}
