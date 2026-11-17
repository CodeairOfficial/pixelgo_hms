<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Phase 8 (A5): per-vendor / per-outlet platform commission override.
 *
 * The most specific active row wins: an outlet row beats a vendor row,
 * which beats the global platform_commission_* settings. Only the
 * platform admin creates these (see Api\Admin\CommissionOverrideController);
 * vendors only read their own effective rate through the earnings endpoint.
 * Deactivated rows are kept as history; the audit trail lives in audit_logs.
 */
class CommissionOverride extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'commission_value' => 'float',
        'effective_from' => 'date',
        'is_active' => 'boolean',
    ];

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }

    public function outlet()
    {
        return $this->belongsTo(BusinessOutlet::class);
    }

    /**
     * Active override for a vendor, outlet first then vendor-wide.
     * Returns null when no override applies (caller falls back to global).
     * Guarded: checkout must never fail because this table is missing.
     */
    public static function activeFor(?int $ownerId, ?int $outletId): ?self
    {
        if (!$ownerId) {
            return null;
        }
        try {
            if (!\Illuminate\Support\Facades\Schema::hasTable('commission_overrides')) {
                return null;
            }
            $today = now()->toDateString();
            $base = static::where('owner_id', $ownerId)
                ->where('is_active', true)
                ->where(function ($q) use ($today) {
                    $q->whereNull('effective_from')->orWhere('effective_from', '<=', $today);
                });
            if ($outletId) {
                $outlet = (clone $base)->where('outlet_id', $outletId)->latest()->first();
                if ($outlet) {
                    return $outlet;
                }
            }
            return $base->whereNull('outlet_id')->latest()->first();
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Commission override lookup failed, using global rate: ' . $e->getMessage());
            return null;
        }
    }
}
