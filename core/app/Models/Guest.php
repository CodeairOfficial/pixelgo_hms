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
        'status',
        'ver_code',
        'ver_code_send_at',
        'email_verified_at',
        'kyc_data'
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
        'kyc_data' => 'object',
        'status' => 'boolean'
    ];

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

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function companions()
    {
        return $this->hasMany(GuestCompanion::class);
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
