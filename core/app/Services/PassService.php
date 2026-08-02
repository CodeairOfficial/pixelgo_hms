<?php

namespace App\Services;

use App\Models\Pass;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class PassService
{
    /**
     * Issue a new zero-cost pass and return screen QR payload URL.
     */
    public function createPass(array $data): array
    {
        $passCode = 'PASS-' . strtoupper(Str::random(6));
        $token = Str::random(32);
        $tokenHash = hash('sha256', $passCode . $token);

        $validFrom = $data['valid_from'] ?? now();
        $ttlHours = (int)($data['ttl_hours'] ?? 8);
        $validUntil = isset($data['valid_until']) ? $data['valid_until'] : now()->addHours($ttlHours);

        $pass = Pass::create([
            'owner_id' => $data['owner_id'],
            'outlet_id' => $data['outlet_id'] ?? null,
            'module_type' => $data['module_type'] ?? 'bar',
            'pass_code' => $passCode,
            'token_hash' => $tokenHash,
            'pass_type' => $data['pass_type'] ?? 'cover_charge',
            'guest_name' => $data['guest_name'] ?? null,
            'guest_phone' => $data['guest_phone'] ?? null,
            'original_balance' => $data['amount'] ?? 0,
            'remaining_balance' => $data['amount'] ?? 0,
            'valid_from' => $validFrom,
            'valid_until' => $validUntil,
            'is_expired' => false,
            'is_cross_outlet' => $data['is_cross_outlet'] ?? false,
            'metadata' => $data['metadata'] ?? [],
        ]);

        $webPassUrl = route('vendor.pass.view', ['token' => $tokenHash]);

        return [
            'success' => true,
            'pass' => $pass,
            'pass_code' => $passCode,
            'token_hash' => $tokenHash,
            'web_pass_url' => $webPassUrl,
            'screen_qr_payload' => [
                'type' => 'PIXELGO_PASS',
                'code' => $passCode,
                'url' => $webPassUrl,
                'valid_until' => $validUntil->toIso8601String(),
            ]
        ];
    }

    /**
     * Deduct balance or validate entry pass.
     */
    public function redeemPass(string $passCode, float $deductAmount, int $ownerId, ?int $outletId = null): array
    {
        return DB::transaction(function () use ($passCode, $deductAmount, $ownerId, $outletId) {
            $pass = Pass::where('pass_code', $passCode)
                ->where('owner_id', $ownerId)
                ->lockForUpdate()
                ->first();

            if (!$pass) {
                return ['success' => false, 'message' => 'Invalid pass code for this owner.'];
            }

            if ($pass->is_expired || ($pass->valid_until && now()->gt($pass->valid_until))) {
                $pass->update(['is_expired' => true]);
                return ['success' => false, 'message' => 'Pass has expired.'];
            }

            if (!$pass->is_cross_outlet && $pass->outlet_id && $outletId && $pass->outlet_id != $outletId) {
                return ['success' => false, 'message' => 'Pass is not valid for this outlet branch.'];
            }

            if ($pass->pass_type === 'event_entry') {
                if ($pass->remaining_balance <= 0) {
                    return ['success' => false, 'message' => 'Pass has already been redeemed.'];
                }
                $pass->remaining_balance = 0;
                $pass->is_expired = true;
                $pass->save();

                return [
                    'success' => true,
                    'message' => 'Entry Pass validated successfully.',
                    'pass' => $pass,
                    'deducted' => $pass->original_balance,
                    'remaining' => 0,
                ];
            }

            if ($pass->remaining_balance < $deductAmount) {
                $deducted = (float)$pass->remaining_balance;
                $pass->remaining_balance = 0;
                $pass->save();

                return [
                    'success' => true,
                    'partial' => true,
                    'message' => 'Partial pass balance applied.',
                    'pass' => $pass,
                    'deducted' => $deducted,
                    'remaining' => 0,
                ];
            }

            $pass->remaining_balance -= $deductAmount;
            if ($pass->remaining_balance <= 0) {
                $pass->is_expired = true;
            }
            $pass->save();

            return [
                'success' => true,
                'message' => 'Pass cover balance applied successfully.',
                'pass' => $pass,
                'deducted' => $deductAmount,
                'remaining' => (float)$pass->remaining_balance,
            ];
        });
    }

    /**
     * Extend pass expiry time by N hours.
     */
    public function extendExpiry(int $passId, int $hours, int $ownerId): array
    {
        $pass = Pass::where('id', $passId)->where('owner_id', $ownerId)->first();
        if (!$pass) {
            return ['success' => false, 'message' => 'Pass not found.'];
        }

        $baseTime = ($pass->valid_until && $pass->valid_until->gt(now())) ? $pass->valid_until : now();
        $newValidUntil = $baseTime->addHours($hours);

        $pass->update([
            'valid_until' => $newValidUntil,
            'is_expired' => false,
        ]);

        return [
            'success' => true,
            'message' => "Pass expiry extended by {$hours} hours.",
            'new_valid_until' => $newValidUntil->toIso8601String(),
            'pass' => $pass,
        ];
    }
}
