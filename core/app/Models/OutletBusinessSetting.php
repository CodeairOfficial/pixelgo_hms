<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OutletBusinessSetting extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'outlet_id',
        'key',
        'value',
    ];

    /**
     * Get the outlet that owns this setting.
     */
    public function outlet()
    {
        return $this->belongsTo(BusinessOutlet::class, 'outlet_id');
    }

    /**
     * Get the setting value with casting based on key.
     */
    public function getValueAttribute($value)
    {
        // Try to decode JSON if it's a JSON string
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                return $decoded;
            }
        }
        
        return $value;
    }

    /**
     * Set the setting value with JSON encoding for arrays/objects.
     */
    public function setValueAttribute($value)
    {
        if (is_array($value) || is_object($value)) {
            $this->attributes['value'] = json_encode($value);
        } else {
            $this->attributes['value'] = $value;
        }
    }

    /**
     * Scope a query to only include settings for a specific key.
     */
    public function scopeKey($query, $key)
    {
        return $query->where('key', $key);
    }

    /**
     * Get a setting value by key for a specific outlet.
     */
    public static function getValue($outletId, $key, $default = null)
    {
        $setting = self::where('outlet_id', $outletId)
            ->where('key', $key)
            ->first();
        
        return $setting ? $setting->value : $default;
    }

    /**
     * Set a setting value by key for a specific outlet.
     */
    public static function setValue($outletId, $key, $value)
    {
        return self::updateOrCreate(
            ['outlet_id' => $outletId, 'key' => $key],
            ['value' => $value]
        );
    }

    /**
     * Remove a setting by key for a specific outlet.
     */
    public static function remove($outletId, $key)
    {
        return self::where('outlet_id', $outletId)
            ->where('key', $key)
            ->delete();
    }
}