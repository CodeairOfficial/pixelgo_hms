<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Auth\Notifications\ResetPassword;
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
        'image',
        'id_proof_type',
        'id_proof_number',
        'id_proof_front_image',
        'id_proof_back_image',
        'id_proof_scanned_at',
        // K5 (Group 10): the real verification-decision columns.
        // kyc_status is ENUM('pending','verified','rejected','expired');
        // see getKycVerificationStatusAttribute() for why it is read
        // through a separate accessor.
        'kyc_status',
        'kyc_verified_at',
        'kyc_verified_by',
        'kyc_rejection_reason',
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
        'kyc_verified_at' => 'datetime',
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

    /**
     * The stock ResetPassword URL points at route('password.reset'),
     * which has no vendor-subdomain route — build the vendor reset URL
     * and hand it to the notification for this send only.
     */
    public function sendPasswordResetNotification($token): void
    {
        $url = route('vendor.guest.password.reset', [
            'token' => $token,
            'email' => $this->getEmailForPasswordReset(),
        ]);
        ResetPassword::createUrlUsing(static fn ($notifiable, $t) => $url);
        try {
            $this->notify(new ResetPassword($token));
        } finally {
            ResetPassword::createUrlUsing(null);
        }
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
     * Unified identity (2026-11-13): wishlist / preferences /
     * testimonials used to hang off the legacy GuestAccount model.
     * They now belong to this Guest (guest_id); see the
     * 2026_11_13_000001 merge migration.
     */
    public function wishlist()
    {
        return $this->hasMany(GuestWishlist::class, 'guest_id');
    }

    public function preferences()
    {
        return $this->hasOne(GuestPreference::class, 'guest_id');
    }

    public function testimonials()
    {
        return $this->hasMany(Testimonial::class, 'guest_email', 'email');
    }

    /**
     * Compatibility accessors so the owner/admin guest screens (built
     * on the legacy GuestAccount fields) keep working unchanged
     * against the unified Guest: full_name/phone/is_active and the
     * firstname/lastname split the owner API returns.
     */
    public function getFullNameAttribute(): string
    {
        return $this->name ?? '';
    }

    public function getFirstnameAttribute(): string
    {
        return strtok($this->name ?? '', ' ') ?: '';
    }

    public function getLastnameAttribute(): string
    {
        $name = trim($this->name ?? '');
        $pos = strpos($name, ' ');
        return $pos === false ? '' : trim(substr($name, $pos + 1));
    }

    public function getPhoneAttribute(): ?string
    {
        return $this->mobile;
    }

    public function getIsActiveAttribute(): bool
    {
        return (bool) $this->status;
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

    // Group 10 (K5): the kyc_status COLUMN holds the vendor's
    // verification decision (ENUM pending/verified/rejected/expired,
    // default pending), but getKycStatusAttribute() above shadows it
    // on read with the document-completeness strings
    // 'Complete'/'Incomplete' — the owner KYC panel
    // (resources/views/owner/kyc/*) and KycCollection's summary
    // counts depend on those strings, so the accessor must NOT be
    // renamed. Read the decision through this accessor instead:
    // $guest->kyc_verification_status returns the real enum value.
    // Writes ($guest->kyc_status = 'verified') still hit the column,
    // because there is no set mutator.
    public function getKycVerificationStatusAttribute()
    {
        return $this->attributes['kyc_status'] ?? 'pending';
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
