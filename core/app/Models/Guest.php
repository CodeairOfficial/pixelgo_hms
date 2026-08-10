<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Guest extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'outlet_id',
        'module_type',
        'hotel_id',
        'name',
        'username',
        'email',
        'password',
        'mobile',
        'address',
        'id_proof_type',
        'id_proof_number',
        'id_proof_front_image',
        'id_proof_back_image',
        'id_proof_scanned_at',
        'nationality',
        'visa_number',
        'visa_type',
        'arrival_at',
        'departure_at',
        'form_c_submitted_at',
        'status',
        'ver_code',
        'ver_code_send_at',
        'email_verified_at',
        'kyc_data',
        'gstin',
        'billing_state_code'
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'ver_code',
        'kyc_data'
    ];

    protected $casts = [
        'id_proof_scanned_at' => 'datetime',
        'email_verified_at' => 'datetime',
        'ver_code_send_at' => 'datetime',
        'arrival_at' => 'date',
        'departure_at' => 'date',
        'form_c_submitted_at' => 'datetime',
        'kyc_data' => 'object',
        'status' => 'boolean'
    ];

    /**
     * Sprint 4 — mask Aadhaar at write time so the raw 12 digits never
     * sit at rest. Other ID types (passport, DL, Voter ID, PAN) are stored
     * unchanged. See [[App\Lib\TaxHelper::maskAadhaar]].
     */
    public function setIdProofNumberAttribute($value): void
    {
        $this->attributes['id_proof_number'] = \App\Lib\TaxHelper::maskAadhaar(
            $this->attributes['id_proof_type'] ?? $this->id_proof_type,
            $value
        );
    }

    public function getIdProofFrontImageUrlAttribute()
    {
        if (!$this->id_proof_front_image) {
            return null;
        }
        
        // The full path is already stored in the database field
        return asset($this->id_proof_front_image);
    }

    public function getIdProofBackImageUrlAttribute()
    {
        if (!$this->id_proof_back_image) {
            return null;
        }
        
        // The full path is already stored in the database field
        return asset($this->id_proof_back_image);
    }

    public function hasIdProof()
    {
        return !empty($this->id_proof_front_image) || !empty($this->id_proof_back_image);
    }

    public function outlet()
    {
        return $this->belongsTo(BusinessOutlet::class, 'outlet_id');
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class, 'hotel_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function companions()
    {
        return $this->hasMany(GuestCompanion::class);
    }

    /**
     * Get the business context string: vendor > business_model > outlet
     */
    public function getBusinessContextAttribute(): string
    {
        $parts = [];
        if ($this->hotel && $this->hotel->owner) $parts[] = $this->hotel->owner->fullname;
        if ($this->module_type) $parts[] = ucfirst($this->module_type);
        if ($this->outlet) $parts[] = $this->outlet->display_name;
        return implode(' > ', $parts) ?: 'N/A';
    }

    public function scopeByOutlet($query, $outletId)
    {
        return $query->where('outlet_id', $outletId);
    }

    public function scopeByHotel($query, $hotelId)
    {
        return $query->where('hotel_id', $hotelId);
    }

    public function scopeByModule($query, $module)
    {
        return $query->where('module_type', $module);
    }

    public function getKycStatusAttribute()
    {
        if ($this->id_proof_type && ($this->id_proof_front_image || $this->id_proof_back_image)) {
            return 'Complete';
        }
        return 'Incomplete';
    }

    public function getIdProofTypeDisplayAttribute()
    {
        $types = [
            'passport' => 'Passport',
            'driving_license' => 'Driving License',
            'national_id' => 'Aadhaar',
            'voter_id' => 'Voter ID',
            'other' => 'Other'
        ];

        return $types[$this->id_proof_type] ?? $this->id_proof_type;
    }
}
