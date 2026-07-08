<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorWebsiteModuleOutlet extends Model
{
    protected $table = 'vendor_website_module_outlets';

    protected $fillable = [
        'website_module_id', 'outlet_id', 'is_primary', 'sort_order'
    ];

    protected $casts = [
        'is_primary' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function websiteModule(): BelongsTo
    {
        return $this->belongsTo(VendorWebsiteModule::class, 'website_module_id');
    }

    public function outlet(): BelongsTo
    {
        return $this->belongsTo(BusinessOutlet::class, 'outlet_id');
    }
}
