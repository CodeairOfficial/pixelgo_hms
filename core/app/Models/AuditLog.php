<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * B4: one row per audited vendor action (scope switch, role change,
 * POS void/draft, login-as start/end, ...). Vendor-scoped by owner_id
 * (the main owner's id); staff rows share the vendor's owner_id.
 */
class AuditLog extends Model
{
    protected $guarded = [];

    protected $casts = [
        'details' => 'array',
    ];

    public function actor()
    {
        return $this->belongsTo(Owner::class, 'actor_id');
    }

    public function outlet()
    {
        return $this->belongsTo(BusinessOutlet::class, 'outlet_id');
    }

    public function property()
    {
        return $this->belongsTo(Hotel::class, 'property_id');
    }
}
