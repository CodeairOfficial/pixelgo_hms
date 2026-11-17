<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LinenItem extends Model
{
    use CurrentOwner;

    protected $fillable = [
        'owner_id', 'hotel_id', 'name', 'category', 'total_quantity',
        'in_use_quantity', 'in_laundry_quantity', 'damaged_quantity',
        'minimum_quantity',
    ];

    public function movements(): HasMany
    {
        return $this->hasMany(LinenMovement::class);
    }

    /** Stock actually on the shelf (not in rooms, laundry or damaged). */
    public function availableQuantity(): int
    {
        return max(0, $this->total_quantity - $this->in_use_quantity
            - $this->in_laundry_quantity - $this->damaged_quantity);
    }

    public function isLowStock(): bool
    {
        return $this->availableQuantity() <= $this->minimum_quantity;
    }
}
