<?php

namespace App\Models;

use App\Models\Bar\BarTable;
use App\Models\Restaurant\RestaurantTable;
use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DiningTableReservation extends Model
{
    use CurrentOwner;

    protected $table = 'dining_table_reservations';

    protected $fillable = [
        'user_id',
        'owner_id',
        'outlet_id',
        'hotel_id',
        'table_id',
        'reservation_type',
        'reservation_number',
        'guest_name',
        'guest_email',
        'guest_phone',
        'guests_count',
        'reservation_date',
        'time_slot',
        'special_requests',
        'status',
        'outlet_slot_id', 'age_confirmed', 'date_of_birth',
    ];

    protected $casts = [
        'guests_count' => 'integer',
        'reservation_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(Owner::class);
    }

    public function outlet(): BelongsTo
    {
        return $this->belongsTo(BusinessOutlet::class, 'outlet_id');
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    public function restaurantTable(): BelongsTo
    {
        return $this->belongsTo(RestaurantTable::class, 'table_id');
    }

    public function barTable(): BelongsTo
    {
        return $this->belongsTo(BarTable::class, 'table_id');
    }
}
