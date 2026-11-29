<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GeneralSetting extends Model
{
    protected $casts = [
        // Gate item 6 follow-up (2026-11-15): the gateway-credentials
        // audit found real secrets still plaintext in this row:
        // LinkedIn socialite client_id/secret (real, 14/16 chars),
        // google_maps_api_key + openweather_api_key (real keys),
        // firebase_config apiKey (real), sms_config (masked dashes
        // today, but this is where live provider secrets land).
        // mail_config / whatsapp_config / channex_config hold the same
        // kind of secret when their method is not php/empty, so they
        // are encrypted too. `encrypted:object` reads back the same
        // stdClass the old `object` cast returned; `encrypted` on
        // channex_config keeps the raw JSON string because the
        // Channex reader json_decode()s it. Existing rows are
        // re-encrypted in place by migration
        // 2026_11_15_000001_encrypt_general_settings_credentials.
        'mail_config' => 'encrypted:object',
        'sms_config' => 'encrypted:object',
        'global_shortcodes' => 'object',
        'socialite_credentials' => 'encrypted:object',
        'firebase_config' => 'encrypted:object',
        'whatsapp_config' => 'encrypted:object',
        'channex_config' => 'encrypted',
        'google_maps_api_key' => 'encrypted',
        'openweather_api_key' => 'encrypted',
        'remind_before_days' => 'array',
        'pwa_install_prompt' => 'boolean',
    ];

    protected $hidden = ['email_template','mail_config','sms_config','system_info'];

    public function siteName($pageTitle = '')
    {
        $pageTitle = empty($pageTitle) ? '' : ' - ' . $pageTitle;
        return $this->site_name . $pageTitle;
    }

    // Grace Period Helper Methods
    public function getDefaultGracePeriodMinutes()
    {
        return $this->default_grace_period_minutes ?? 30; // Default 30 minutes
    }

    public function getLateCheckoutHourlyLimit()
    {
        return $this->late_checkout_hourly_limit ?? 4; // Default 4 hours before daily charge
    }

    protected static function boot()
    {
        parent::boot();
        static::saved(function(){
            \Cache::forget('GeneralSetting');
        });
    }
}
