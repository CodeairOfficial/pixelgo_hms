<?php

namespace App\Models;

use App\Constants\Status;
use Illuminate\Database\Eloquent\Model;

class GatewayCurrency extends Model
{

    protected $hidden = [
        'gateway_parameter'
    ];

    // Gate item 6 (2026-11-13): per-currency gateway credentials were
    // plaintext JSON at rest. `encrypted` encrypts the raw JSON string
    // on write and decrypts on read, so every Gateway/* controller
    // that does json_decode($currency->gateway_parameter) keeps
    // working unchanged. Existing rows are re-encrypted in place by
    // migration 2026_11_13_000001_encrypt_gateway_credentials_at_rest
    // (0 rows at the time of the change; this protects future rows).
    protected $casts = ['status' => 'boolean', 'gateway_parameter' => 'encrypted'];

    // Relation
    public function method()
    {
        return $this->belongsTo(Gateway::class, 'method_code', 'code');
    }

    public function currencyIdentifier()
    {
        return $this->name ?? $this->method->name . ' ' . $this->currency;
    }

    public function scopeBaseCurrency()
    {
        return $this->method->crypto == Status::ENABLE ? 'USD' : $this->currency;
    }

    public function scopeBaseSymbol()
    {
        return $this->method->crypto == Status::ENABLE ? '$' : $this->symbol;
    }

}
