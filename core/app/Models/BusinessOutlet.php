<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\CurrentOwner;

class BusinessOutlet extends Model
{
    use HasFactory, SoftDeletes, CurrentOwner;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'owner_id',
        'payment_owner_id',
        'module',
        'name',
        'slug',
        'business_name',
        'email',
        'phone',
        'gst_number',
        'pan_number',
        'upi_id',
        'upi_name',
        'address',
        'city',
        'state',
        'country',
        'postal_code',
        'currency',
        'timezone',
        'logo',
        'website',
        'description',
        'hotel_id',
        'property_id',
        'is_default',
        'is_active',
        'settings',
        'state_code',
        'vat_percent',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'is_default' => 'boolean',
        'is_active' => 'boolean',
        'settings' => 'array',
    ];

    /**
     * Get the owner that owns the business outlet.
     */
    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }

    /**
     * Per-outlet payment setup: the owner this outlet's orders settle
     * to, when set. Null means the outlet settles to the vendor default.
     */
    public function paymentOwner()
    {
        return $this->belongsTo(Owner::class, 'payment_owner_id');
    }

    /**
     * Get the hotel associated with this outlet (for hotel module).
     */
    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    /**
     * Get the property (Hotel) this outlet/branch belongs to.
     */
    public function property()
    {
        return $this->belongsTo(Hotel::class, 'property_id');
    }

    /**
     * Get the business settings for this outlet.
     */
    public function businessSettings()
    {
        return $this->hasMany(OwnerBusinessSetting::class, 'outlet_id');
    }

    /**
     * Get the outlet-specific settings.
     * There is no OutletBusinessSetting model; outlet settings live on
     * OwnerBusinessSetting (outlet_id), same as businessSettings().
     */
    public function outletSettings()
    {
        return $this->hasMany(OwnerBusinessSetting::class, 'outlet_id');
    }

    /**
     * Scope a query to only include active outlets.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include outlets of a specific module.
     */
    public function scopeModule($query, $module)
    {
        return $query->where('module', $module);
    }

    /**
     * Scope a query to only include default outlets.
     */
    public function scopeDefault($query)
    {
        return $query->where('is_default', true);
    }

    /**
     * Get the outlet's business name or fall back to name.
     */
    public function getDisplayNameAttribute()
    {
        return $this->business_name ?: $this->name;
    }

    /**
     * Check if this outlet belongs to a specific module.
     */
    public function isModule($module)
    {
        return $this->module === $module;
    }

    /**
     * Get the outlet's address as a formatted string.
     */
    public function getFullAddressAttribute()
    {
        $parts = [];
        if ($this->address) $parts[] = $this->address;
        if ($this->city) $parts[] = $this->city;
        if ($this->state) $parts[] = $this->state;
        if ($this->country) $parts[] = $this->country;
        if ($this->postal_code) $parts[] = $this->postal_code;
        
        return implode(', ', $parts);
    }

    /**
     * Get the outlet's contact information.
     */
    public function getContactInfoAttribute()
    {
        $info = [];
        if ($this->email) $info['email'] = $this->email;
        if ($this->phone) $info['phone'] = $this->phone;
        if ($this->website) $info['website'] = $this->website;
        
        return $info;
    }
}