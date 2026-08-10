<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OwnerBusinessSetting extends Model
{
    use HasFactory, CurrentOwner;

    protected $guarded = ['id'];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'address' => 'object',
    ];

    /**
     * Get the owner that owns the business setting.
     */
    public function owner()
    {
        return $this->belongsTo(Owner::class, 'owner_id');
    }

    /**
     * Get the outlet associated with this business setting.
     */
    public function outlet()
    {
        return $this->belongsTo(BusinessOutlet::class, 'outlet_id');
    }

    /**
     * Scope a query to only include settings for a specific module.
     */
    public function scopeModule($query, $module)
    {
        return $query->where('module', $module);
    }

    /**
     * Scope a query to only include settings for a specific outlet.
     */
    public function scopeOutlet($query, $outletId)
    {
        return $query->where('outlet_id', $outletId);
    }

    /**
     * Scope a query to only include default settings (no outlet specified).
     */
    public function scopeDefault($query)
    {
        return $query->whereNull('outlet_id');
    }

    /**
     * Check if this is a default setting (not associated with a specific outlet).
     */
    public function isDefault()
    {
        return is_null($this->outlet_id);
    }

    /**
     * Check if this setting belongs to a specific outlet.
     */
    public function belongsToOutlet($outletId)
    {
        return $this->outlet_id == $outletId;
    }

    /**
     * Get the business name with outlet context.
     */
    public function getBusinessNameWithOutletAttribute()
    {
        $name = $this->business_name;
        
        if ($this->outlet) {
            $name .= ' - ' . $this->outlet->name;
        }
        
        return $name;
    }

    /**
     * Get the full address with formatting.
     */
    public function getFullAddressAttribute()
    {
        $address = $this->address;
        
        if (is_object($address) || is_array($address)) {
            $parts = [];
            if (isset($address->address_line_1)) $parts[] = $address->address_line_1;
            if (isset($address->address_line_2)) $parts[] = $address->address_line_2;
            if (isset($address->city)) $parts[] = $address->city;
            if (isset($address->state)) $parts[] = $address->state;
            if (isset($address->country)) $parts[] = $address->country;
            if (isset($address->postal_code)) $parts[] = $address->postal_code;
            
            return implode(', ', $parts);
        }
        
        return $this->address;
    }
}
