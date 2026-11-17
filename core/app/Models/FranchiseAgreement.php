<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Franchise agreement: brand owner -> franchisee owner -> outlet.
 *
 * The franchisee is a top-level Owner (parent_id 0) with its own
 * Razorpay linked account, bank account, KYC and UPI — never a staff
 * sub-account (a sub-account shares the parent's money path).
 * commission_value is the brand's share of the vendor amount, after
 * the platform fee (plan default; see RazorpayVerifyService).
 * A franchisee outlet with no ACTIVE agreement fails loud at checkout.
 */
class FranchiseAgreement extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'commission_value' => 'float',
        'starts_on' => 'date',
        'ends_on' => 'date',
    ];

    public function brand()
    {
        return $this->belongsTo(Owner::class, 'brand_owner_id');
    }

    public function franchisee()
    {
        return $this->belongsTo(Owner::class, 'franchisee_owner_id');
    }

    public function outlet()
    {
        return $this->belongsTo(BusinessOutlet::class, 'outlet_id');
    }

    public function isActive(): bool
    {
        if ($this->status !== 'active') {
            return false;
        }
        $today = now()->toDateString();
        if ($this->starts_on && $this->starts_on->toDateString() > $today) {
            return false;
        }
        if ($this->ends_on && $this->ends_on->toDateString() < $today) {
            return false;
        }
        return true;
    }

    /** Active agreement for an outlet on the booking date, or null. */
    public static function activeForOutlet(int $outletId): ?self
    {
        $today = now()->toDateString();
        return static::where('outlet_id', $outletId)
            ->where('status', 'active')
            ->where(function ($q) use ($today) {
                $q->whereNull('starts_on')->orWhere('starts_on', '<=', $today);
            })
            ->where(function ($q) use ($today) {
                $q->whereNull('ends_on')->orWhere('ends_on', '>=', $today);
            })
            ->latest()
            ->first();
    }
}
