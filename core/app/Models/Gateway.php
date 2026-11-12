<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gateway extends Model
{
    protected $table = 'gateways';
    
    protected $guarded = ['id'];

    protected $casts = [
        // Gate item 6 (2026-11-13): platform gateway credentials were
        // plaintext JSON at rest (31 rows). `encrypted:object` is a
        // drop-in for the old `object` cast: reads still return a
        // stdClass (Binance/MercadoPago/NowPayments read it that way),
        // writes encrypt with the app key automatically. Existing rows
        // are re-encrypted in place by migration
        // 2026_11_13_000001_encrypt_gateway_credentials_at_rest.
        'gateway_parameters' => 'encrypted:object',
        'supported_currencies' => 'object',
        'crypto' => 'object',
        'extra' => 'object',
    ];

    public function currencies()
    {
        return $this->hasMany(GatewayCurrency::class, 'method_code', 'code');
    }

    public function singleCurrency()
    {
        return $this->hasOne(GatewayCurrency::class, 'method_code', 'code');
    }

    public function scopeCrypto()
    {
        return $this->crypto == 1;
    }

    public function scopeAutomatic()
    {
        return $this->where('code', '<', 1000);
    }

    public function scopeManual()
    {
        return $this->where('code', '>=', 1000);
    }
}
