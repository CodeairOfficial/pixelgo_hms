<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LedgerAccount extends Model
{
    use CurrentOwner;

    protected $table = 'chart_of_accounts';

    protected $fillable = [
        'owner_id', 'code', 'name', 'account_type', 'cash_box_type', 'is_system',
    ];

    protected $casts = ['is_system' => 'boolean'];

    public function entries(): HasMany
    {
        return $this->hasMany(LedgerEntry::class, 'account_id');
    }

    /** Seed the standard chart of accounts for an owner (idempotent). */
    public static function seedForOwner(int $ownerId): void
    {
        $defaults = [
            ['1000', 'Cash in Hand', 'asset', 'cash'],
            ['1010', 'Bank Account', 'asset', 'bank'],
            ['1020', 'UPI Collections', 'asset', 'upi'],
            ['1030', 'Card Collections', 'asset', 'card'],
            ['1100', 'Guest Receivables', 'asset', null],
            ['2000', 'Guest Advances', 'liability', null],
            ['2100', 'Tax Payable (GST)', 'liability', null],
            ['3000', 'Owner Capital', 'equity', null],
            ['4000', 'Room Revenue', 'income', null],
            ['4100', 'Restaurant Revenue', 'income', null],
            ['4200', 'Other Income', 'income', null],
            ['5000', 'Linen & Housekeeping', 'expense', 'cash'],
            ['5010', 'Food & Beverage Cost', 'expense', 'cash'],
            ['5020', 'Utilities', 'expense', 'bank'],
            ['5030', 'Salaries & Wages', 'expense', 'bank'],
            ['5040', 'Maintenance & Repairs', 'expense', 'cash'],
            ['5050', 'Marketing', 'expense', 'upi'],
            ['5090', 'Miscellaneous Expense', 'expense', 'cash'],
        ];
        foreach ($defaults as [$code, $name, $type, $box]) {
            static::firstOrCreate(
                ['owner_id' => $ownerId, 'code' => $code],
                ['name' => $name, 'account_type' => $type, 'cash_box_type' => $box, 'is_system' => true]
            );
        }
    }
}
