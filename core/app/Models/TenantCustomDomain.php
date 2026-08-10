<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TenantCustomDomain extends Model
{
    protected $fillable = [
        'vendor_id',
        'hotel_id',
        'custom_domain',
        'cname_target',
        'verification_token',
        'verification_method',
        'verification_status',
        'is_active',
        'last_verified_at',
        'cloudflare_zone_id',
        'cloudflare_record_id',
        'ssl_status',
        'ssl_last_checked_at',
        'cloudflare_hostname_id',
    ];

    public function vendor()
    {
        return $this->belongsTo(Owner::class, 'vendor_id');
    }
}
