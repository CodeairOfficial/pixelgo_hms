<?php

namespace App\Models;

use App\Constants\Status;
use App\Traits\ApiQuery;
use App\Traits\OwnerNotify;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Owner extends Authenticatable
{
    use  OwnerNotify, ApiQuery, HasApiTokens;
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'primary_domain',
        'auto_payment',
        'razorpay_customer_id',
        'hide_cron_popup',
        'hide_changelog_popup',
        'setup_step',
        'plan_id',
        'is_free_trial',
        'trial_ends_at',
        'single_business_mode_locked'
    ];
    
    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token', 'ver_code', 'balance', 'device_fingerprint'
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'ver_code_send_at'  => 'datetime',
        'form_data'         => 'object',
        'address'           => 'object',
        'hide_cron_popup'   => 'boolean',
        'hide_changelog_popup' => 'boolean',
        'is_free_trial'     => 'boolean',
        'trial_ends_at'     => 'datetime',
        'setup_step'        => 'integer',
        'business_modes'    => 'array',
        'single_business_mode_locked' => 'boolean'
    ];

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function loginLogs()
    {
        return $this->hasMany(OwnerLogin::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class)->orderBy('id', 'desc');
    }

    public function deposits()
    {
        return $this->hasMany(Deposit::class)->where('status', '!=', Status::PAYMENT_INITIATE);
    }

    public function withdrawals()
    {
        return $this->hasMany(Withdrawal::class)->where('status', '!=', Status::PAYMENT_INITIATE);
    }

    public function tickets()
    {
        return $this->hasMany(SupportTicket::class, 'owner_id');
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function hrmDepartment()
    {
        return $this->belongsTo(HrmDepartment::class, 'hrm_department_id');
    }

    public function hrmPosition()
    {
        return $this->belongsTo(HrmPosition::class, 'hrm_position_id');
    }

    /**
     * Get the reseller that referred this owner
     */
    public function reseller()
    {
        return $this->belongsTo(Reseller::class, 'reseller_id');
    }

    public function hotelSetting()
    {
        return $this->hasOne(HotelSetting::class);
    }

    public function hotels()
    {
        return $this->hasMany(Hotel::class);
    }

    /**
     * Get all vendor websites for this owner
     */
    public function vendorWebsites()
    {
        return $this->hasMany(VendorWebsite::class);
    }

    /**
     * Get the primary vendor website
     */
    public function primaryWebsite()
    {
        return $this->hasOne(VendorWebsite::class)->where('is_active', true)->latest();
    }

    public function roomTypes()
    {
        return $this->hasMany(RoomType::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function coverPhotos()
    {
        return $this->hasMany(CoverPhoto::class);
    }

    public function deviceTokens()
    {
        return $this->hasMany(DeviceToken::class);
    }

    public function outlets()
    {
        return $this->belongsToMany(\App\Models\Hotel::class, 'staff_outlets', 'staff_id', 'hotel_id');
    }

    /**
     * Business outlet ids this owner/staff member is authorised for.
     *
     * Group 4: the single source of truth for staff outlet authorisation.
     * A main owner (parent_id 0) is authorised for every outlet of the
     * vendor. A staff member is authorised for the outlets in the
     * staff_outlets pivot (outlet_id rows, plus every outlet of the pivot
     * hotel_ids), falling back to the legacy allowed_hotel_ids JSON column
     * where the pivot has no rows yet. A staff member with no assignment
     * anywhere gets an empty list: strict branch isolation means "no
     * assignment" is "no access", never "all outlets".
     */
    public function authorisedOutletIds(): array
    {
        $vendorId = $this->parent_id > 0 ? $this->parent_id : $this->id;

        if ($this->parent_id == 0) {
            return BusinessOutlet::where('owner_id', $vendorId)->orderBy('id')->pluck('id')->all();
        }

        $pivot = \Illuminate\Support\Facades\DB::table('staff_outlets')
            ->where('staff_id', $this->id)
            ->get();

        // The pivot is unique per (staff, hotel) with one optional
        // outlet_id: a row with an outlet authorises exactly that outlet;
        // a row with outlet_id null authorises every outlet of the hotel.
        $outletIds = $pivot->whereNotNull('outlet_id')->pluck('outlet_id')->all();
        $hotelIds = $pivot->whereNull('outlet_id')->pluck('hotel_id')->all();

        // Legacy fallback: the allowed_hotel_ids JSON column predates the
        // pivot. Only used when the pivot has no rows for this staff member.
        if ($pivot->isEmpty() && !empty($this->allowed_hotel_ids)) {
            $legacy = json_decode($this->allowed_hotel_ids, true);
            if (is_array($legacy)) {
                $hotelIds = array_merge($hotelIds, array_map('intval', $legacy));
            }
        }

        $hotelIds = array_values(array_unique(array_map('intval', $hotelIds)));
        $outletIds = array_values(array_unique(array_map('intval', $outletIds)));

        if (empty($hotelIds) && empty($outletIds)) {
            return [];
        }

        $query = BusinessOutlet::where('owner_id', $vendorId);
        $query->where(function ($q) use ($hotelIds, $outletIds) {
            if (!empty($outletIds)) {
                $q->orWhereIn('id', $outletIds);
            }
            if (!empty($hotelIds)) {
                $q->orWhereIn('hotel_id', $hotelIds);
            }
        });

        return $query->orderBy('id')->pluck('id')->all();
    }

    /**
     * Get all business outlets for this owner.
     */
    public function businessOutlets()
    {
        return $this->hasMany(BusinessOutlet::class);
    }

    /**
     * Get business outlets for a specific module.
     */
    public function businessOutletsByModule($module)
    {
        return $this->businessOutlets()->where('module', $module);
    }

    /**
     * Get the default business outlet for a specific module.
     */
    public function defaultBusinessOutlet($module)
    {
        return $this->businessOutlets()
            ->where('module', $module)
            ->where('is_default', true)
            ->first();
    }

    /**
     * Get active business outlets for a specific module.
     */
    public function activeBusinessOutlets($module)
    {
        return $this->businessOutlets()
            ->where('module', $module)
            ->where('is_active', true);
    }

    /**
     * Get all business settings for this owner.
     */
    public function businessSettings()
    {
        return $this->hasMany(OwnerBusinessSetting::class);
    }

    /**
     * Get business settings for a specific outlet.
     */
    public function businessSettingsForOutlet($outletId)
    {
        return $this->businessSettings()->where('outlet_id', $outletId);
    }

    /**
     * Get business settings for a specific module.
     */
    public function businessSettingsForModule($module)
    {
        return $this->businessSettings()->where('module', $module);
    }

    /**
     * Get business settings for a specific module and outlet.
     */
    public function businessSettingsForModuleAndOutlet($module, $outletId)
    {
        return $this->businessSettings()
            ->where('module', $module)
            ->where('outlet_id', $outletId);
    }

    public function mobileNumber(): Attribute
    {
        return new Attribute(
            get: fn () => $this->dial_code . $this->mobile,
        );
    }

    public function fullname(): Attribute
    {
        return new Attribute(
            get: function () {
                return $this->firstname . ' ' . $this->lastname;
            }
        );
    }

    public function featureBadge(): Attribute
    {
        return new Attribute(
            function () {
                $html = '';

                if ($this->is_featured == Status::YES) {
                    $html = '<span class="badge badge--success">' . trans('Featured') . '</span>';
                } else {
                    $html = '<span class="badge badge--dark">' . trans('Unfeatured') . '</span>';
                }

                return $html;
            }
        );
    }

    public function statusBadge(): Attribute
    {
        return new Attribute(
            function () {
                $html = '';

                if ($this->status == Status::YES) {
                    $html = '<span class="badge badge--success">' . trans('Active') . '</span>';
                } else {
                    $html = '<span class="badge badge--dark">' . trans('Banned') . '</span>';
                }

                return $html;
            }
        );
    }

    //scope
    public function scopeOwner($query)
    {
        $query->where('parent_id', 0);
    }

    public function scopeOwnerRequest($query)
    {
        $query->owner()->where('status', Status::USER_REQUEST);
    }

    public function scopeActive($query)
    {
        $query->where('status', Status::USER_ACTIVE);
    }

    public function scopeNotExpired($query)
    {
        $query->whereDate('expire_at', '>=', now());
    }

    public function scopeBanned($query)
    {
        $query->where('status', Status::USER_BAN);
    }

    public function scopeFeatured($query)
    {
        $query->where('is_featured', Status::YES);
    }

    public function scopeWithBalance($query)
    {
        return $query->where('balance', '>', 0);
    }
}
