<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorWebsiteMenu extends Model
{
    protected $table = 'vendor_website_menus';

    protected $fillable = [
        'owner_id',
        'outlet_id',
        'parent_id',
        'menu_location',
        'title',
        'link_type',
        'target_value',
        'icon_class',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function parent()
    {
        return $this->belongsTo(VendorWebsiteMenu::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(VendorWebsiteMenu::class, 'parent_id')->orderBy('sort_order', 'asc');
    }
}
