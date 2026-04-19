<?php

namespace App\Models;

use App\Models\ResellerTransaction;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Reseller extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $guarded = ['id'];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'address' => 'object',
        'social_links' => 'object',
        'bank_details' => 'object',
        'ver_code_send_at' => 'datetime',
        'ts' => 'datetime',
    ];

    /**
     * Get the vendors (owners) referred by this reseller
     */
    public function referrals()
    {
        return $this->hasMany(Owner::class, 'reseller_id');
    }

    /**
     * Get transactions for this reseller
     */
    public function transactions()
    {
        return $this->hasMany(ResellerTransaction::class, 'reseller_id');
    }

    /**
     * Get withdrawals for this reseller
     */
    public function withdrawals()
    {
        return $this->hasMany(ResellerWithdrawal::class, 'reseller_id');
    }

    public function getFullnameAttribute()
    {
        return $this->firstname . ' ' . $this->lastname;
    }

    /**
     * Credit commission to reseller
     */
    public static function creditCommission($owner, $amount, $trx)
    {
        if (!$owner->reseller_id) {
            return;
        }

        $reseller = self::find($owner->reseller_id);
        if (!$reseller || $reseller->status != 1) {
            return;
        }

        $gs = gs();
        $commissionAmount = 0;

        if ($gs->platform_commission_type == 'percentage') {
            $commissionAmount = ($amount * $gs->platform_commission_value) / 100;
        } else {
            $commissionAmount = $gs->platform_commission_value;
        }

        if ($commissionAmount <= 0) {
            return;
        }

        $reseller->balance += $commissionAmount;
        $reseller->total_earned += $commissionAmount;
        $reseller->save();

        $transaction = new ResellerTransaction();
        $transaction->reseller_id = $reseller->id;
        $transaction->amount = $commissionAmount;
        $transaction->post_balance = $reseller->balance;
        $transaction->trx_type = '+';
        $transaction->details = 'Commission from ' . $owner->firstname . ' ' . $owner->lastname . ' (Vendor ID: ' . $owner->id . ')';
        $transaction->trx = $trx;
        $transaction->remark = 'commission';
        $transaction->save();
        
        // Notify Reseller
        notify($reseller, 'RESELLER_COMMISSION_CREDITED', [
            'amount' => showAmount($commissionAmount),
            'post_balance' => showAmount($reseller->balance),
            'vendor' => $owner->firstname . ' ' . $owner->lastname,
            'trx' => $trx
        ]);
    }
}
