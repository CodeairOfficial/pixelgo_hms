<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorWebsiteSetting extends Model
{
    protected $table = 'vendor_website_settings';

    protected $fillable = [
        'owner_id',
        'outlet_id',
        'business_model',
        'utility_bar_enabled',
        'utility_phone',
        'utility_address',
        'announcement_text',
        'currency_code',
        'logo_light',
        'logo_dark',
        'logo_height',
        'menu_style',
        'social_links',
        'footer_description',
        'mandatory_credit',
        'mandatory_credit_url',
        'hotel_stay_instructions',
        'mail_driver',
        'smtp_host',
        'smtp_port',
        'smtp_username',
        'smtp_password',
        'smtp_encryption',
        'from_address',
        'from_name',
    ];

    protected $casts = [
        'utility_bar_enabled' => 'boolean',
        'social_links' => 'array',
        'hotel_stay_instructions' => 'array',
    ];

    public function owner()
    {
        return $this->belongsTo(Owner::class, 'owner_id');
    }

    public function outlet()
    {
        return $this->belongsTo(BusinessOutlet::class, 'outlet_id');
    }
}
