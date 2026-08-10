<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gateway extends Model
{
    protected $table = 'gateways';
    
    protected $guarded = ['id'];

    protected $casts = [
        'gateway_parameters' => 'object',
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
