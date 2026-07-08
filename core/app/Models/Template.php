<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Template extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'thumbnail_url',
        'preview_url',
        'category',
        'tags',
        'color_palette',
        'supported_modules',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'color_palette' => 'array',
        'supported_modules' => 'array',
    ];

    /**
     * Check if this template supports a specific business module
     */
    public function supportsModule(string $module): bool
    {
        if (empty($this->supported_modules)) {
            return true; // Legacy templates support everything
        }
        return in_array($module, $this->supported_modules);
    }

    /**
     * Check if template supports all given modules
     */
    public function supportsAllModules(array $modules): bool
    {
        if (empty($this->supported_modules)) {
            return true;
        }
        return empty(array_diff($modules, $this->supported_modules));
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }
}
