<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GeneralSetting extends Model
{
    protected $casts = [
        'mail_config' => 'object',
        'sms_config' => 'object',
        'global_shortcodes' => 'object',
        'socialite_credentials' => 'object',
        'firebase_config' => 'object',
        'remind_before_days' => 'array',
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
