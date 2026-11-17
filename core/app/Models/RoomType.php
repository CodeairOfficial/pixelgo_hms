<?php

namespace App\Models;

use App\Constants\Status;
use App\Traits\CurrentOwner;
use App\Traits\GlobalStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Str;

class RoomType extends Model
{
    use GlobalStatus, CurrentOwner;

    protected static function boot()
    {
        parent::boot();

        // Group 10 (S19): the slug column was in $fillable but never
        // existed in the DB, so /rooms/{slug} 500d and every room link
        // rendered with a null slug. Auto-set it from the name,
        // unique per hotel, so room links never break again.
        static::saving(function (RoomType $roomType) {
            if (empty($roomType->slug) && $roomType->name) {
                $base = Str::slug($roomType->name) ?: 'room';
                $slug = $base;
                $n = 2;
                while (static::where('hotel_id', $roomType->hotel_id)
                    ->where('slug', $slug)
                    ->where('id', '!=', $roomType->id ?? 0)
                    ->exists()) {
                    $slug = $base . '-' . $n++;
                }
                $roomType->slug = $slug;
            }
        });
    }
    protected $fillable = [
        'name',
        'slug',
        'total_room',
        'daily_price',
        'single_occupancy_price',
        'double_occupancy_price',
        'channex_room_type_id',
        'channex_rate_plan_id',
        'hourly_price',
        'monthly_price',
        'discount',
        'cancellation_fee',
        'description',
        'amenities',
        'keywords',
        'is_hourly_enabled',
        'is_daily_enabled',
        'is_monthly_enabled'
    ];
    
    protected $casts = [
        'keywords' => 'array',
        'beds'     => 'array'
    ];
    protected $appends = ['image', 'discounted_daily_price', 'discount', 'discounted_hourly_price', 'discounted_monthly_fare', 'hourly_discount', 'monthly_discount', 'fare'];

    public function image(): Attribute
    {
        return new Attribute(
            get: function () {
                $image = $this->images->first();
                return getImage(getFilePath('roomTypeImage') . '/' . @$image->image, getFileSize('roomTypeImage'));
            }
        );
    }

    public function fare(): Attribute
    {
        return new Attribute(
            get: function () {
                return $this->daily_price;
            }
        );
    }

    public function discount(): Attribute
    {
        return new Attribute(
            get: function () {
                return $this->daily_price * $this->discount_percentage / 100;
            }
        );
    }

    public function discountedDailyPrice(): Attribute
    {
        return new Attribute(
            get: function () {
                $discount = $this->daily_price * $this->discount_percentage / 100;
                return $this->daily_price - $discount;
            }
        );
    }

    public function monthlyDiscount(): Attribute
    {
        return new Attribute(
            get: function () {
                return $this->monthly_price * $this->discount_percentage / 100;
            }
        );
    }

    public function discountedMonthlyFare(): Attribute
    {
        return new Attribute(
            get: function () {
                $discount = $this->monthly_price * $this->discount_percentage / 100;
                return $this->monthly_price - $discount;
            }
        );
    }

    public function hourlyDiscount(): Attribute
    {
        return new Attribute(
            get: function () {
                return $this->hourly_price * $this->discount_percentage / 100;
            }
        );
    }

    public function discountedHourlyFare(): Attribute
    {
        return new Attribute(
            get: function () {
                $discount = $this->hourly_price * $this->discount_percentage / 100;
                return $this->hourly_price - $discount;
            }
        );
    }

    public function discountedHourlyPrice(): Attribute
    {
        return new Attribute(
            get: function () {
                $discount = $this->hourly_price * $this->discount_percentage / 100;
                return $this->hourly_price - $discount;
            }
        );
    }

    public function amenities()
    {
        return $this->belongsToMany(Amenity::class, 'room_type_amenities', 'room_type_id', 'amenities_id')->withTimestamps();
    }

    public function facilities()
    {
        return $this->belongsToMany(Facility::class, 'room_type_facilities', 'room_type_id', 'facility_id')->withTimestamps();
    }

    public function rooms()
    {
        return $this->hasMany(Room::class);
    }

    public function activeRooms()
    {
        return $this->hasMany(Room::class)->active();
    }

    public function images()
    {
        return $this->hasMany(RoomTypeImage::class);
    }

    public function bookedRooms()
    {
        return $this->hasMany(BookedRoom::class)->active();
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', Status::ROOM_TYPE_FEATURED);
    }

    public function featureBadge(): Attribute
    {
        return new Attribute(
            function () {
                $html = '';

                if ($this->is_featured == Status::ROOM_TYPE_FEATURED) {
                    $html = '<span class="badge badge--primary">' . trans('Featured') . '</span>';
                } else {
                    $html = '<span class="badge badge--dark">' . trans('Unfeatured') . '</span>';
                }

                return $html;
            }
        );
    }

    public function dealShowingBadge(): Attribute
    {
        return new Attribute(
            function () {
                $html = '';

                if ($this->deal_shown_status == Status::ENABLE) {
                    $html = '<span class="badge badge--success">' . trans('Shown') . '</span>';
                } else {
                    $html = '<span class="badge badge--dark">' . trans('Hidden') . '</span>';
                }

                return $html;
            }
        );
    }

    public function isHourlyEnabled()
    {
        return $this->is_hourly_enabled == 1;
    }

    public function scopeHourlyEnabled($query)
    {
        return $query->where('is_hourly_enabled', 1);
    }

    public function getHourlyPriceForDuration($hours)
    {
        return $this->discounted_hourly_price * $hours;
    }

    public function getDailyPriceForDuration($days)
    {
        return $this->discounted_daily_price * $days;
    }

    public function getMonthlyPriceForDuration($months)
    {
        return $this->discounted_monthly_fare * $months;
    }

    public function isDailyEnabled()
    {
        return $this->is_daily_enabled == 1;
    }

    public function isMonthlyEnabled()
    {
        return $this->is_monthly_enabled == 1;
    }

    public function scopeDailyEnabled($query)
    {
        return $query->where('is_daily_enabled', 1);
    }

    public function scopeMonthlyEnabled($query)
    {
        return $query->where('is_monthly_enabled', 1);
    }
}
