<?php

namespace App\Models;

use App\Constants\Status;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function scopeActive($query)
    {
        $query->whereHas('city', function ($city) {
            $city->whereHas('country', function ($country) {
                $country->where('status', Status::ENABLE);
            });
        });
    }
}
