<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Model;

class SupportSetting extends Model
{
    use CurrentOwner;

    protected $fillable = [
        'owner_id', 'support_owner_name', 'support_owner_email',
        'whatsapp_number', 'response_hours_standard', 'response_hours_urgent',
        'night_cover_start', 'night_cover_end', 'night_cover_note',
    ];

    public static function forOwner(int $ownerId): self
    {
        return static::firstOrCreate(
            ['owner_id' => $ownerId],
            [
                'response_hours_standard' => (int) config('pixelgo_competitor.support.response_hours_standard', 4),
                'response_hours_urgent' => (int) config('pixelgo_competitor.support.response_hours_urgent', 1),
                'night_cover_start' => config('pixelgo_competitor.support.night_cover_start', '18:00'),
                'night_cover_end' => config('pixelgo_competitor.support.night_cover_end', '08:00'),
                'whatsapp_number' => config('pixelgo_competitor.support.whatsapp_number'),
            ]
        );
    }
}
