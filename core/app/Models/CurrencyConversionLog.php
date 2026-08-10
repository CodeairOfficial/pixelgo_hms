<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CurrencyConversionLog extends Model
{
    protected $fillable = [
        'owner_id',
        'booking_id',
        'transaction_id',
        'from_currency',
        'from_amount',
        'to_currency',
        'to_amount',
        'exchange_rate',
        'surcharge_amount',
        'total_converted',
        'conversion_type',
        'metadata'
    ];

    protected $casts = [
        'from_amount' => 'decimal:8',
        'to_amount' => 'decimal:8',
        'exchange_rate' => 'decimal:8',
        'surcharge_amount' => 'decimal:8',
        'total_converted' => 'decimal:8',
        'metadata' => 'array'
    ];

    /**
     * Relationship with owner
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(Owner::class);
    }

    /**
     * Relationship with booking
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Relationship with transaction
     */
    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    /**
     * Get conversion details
     */
    public function getConversionDetailsAttribute(): string
    {
        return "{$this->from_amount} {$this->from_currency} → {$this->to_amount} {$this->to_currency}";
    }

    /**
     * Get surcharge percentage
     */
    public function getSurchargePercentageAttribute(): float
    {
        if ($this->from_amount == 0) {
            return 0;
        }
        
        return (float) (($this->surcharge_amount / $this->from_amount) * 100);
    }

    /**
     * Scope for conversion type
     */
    public function scopeConversionType($query, $type)
    {
        return $query->where('conversion_type', $type);
    }

    /**
     * Scope for date range
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    /**
     * Scope for owner
     */
    public function scopeOwner($query, $ownerId)
    {
        return $query->where('owner_id', $ownerId);
    }

    /**
     * Scope for currency pair
     */
    public function scopeCurrencyPair($query, $fromCurrency, $toCurrency)
    {
        return $query->where('from_currency', $fromCurrency)
                    ->where('to_currency', $toCurrency);
    }

    /**
     * Log a conversion
     */
    public static function logConversion(array $data): self
    {
        return self::create([
            'owner_id' => $data['owner_id'] ?? null,
            'booking_id' => $data['booking_id'] ?? null,
            'transaction_id' => $data['transaction_id'] ?? null,
            'from_currency' => $data['from_currency'],
            'from_amount' => $data['from_amount'],
            'to_currency' => $data['to_currency'],
            'to_amount' => $data['to_amount'],
            'exchange_rate' => $data['exchange_rate'],
            'surcharge_amount' => $data['surcharge_amount'] ?? 0,
            'total_converted' => $data['total_converted'] ?? $data['to_amount'],
            'conversion_type' => $data['conversion_type'],
            'metadata' => $data['metadata'] ?? []
        ]);
    }

    /**
     * Get total conversions for a period
     */
    public static function getTotalConversions(string $period = 'month', ?int $ownerId = null): array
    {
        $query = self::query();
        
        if ($ownerId) {
            $query->where('owner_id', $ownerId);
        }
        
        $now = now();
        
        switch ($period) {
            case 'day':
                $startDate = $now->copy()->startOfDay();
                $endDate = $now->copy()->endOfDay();
                break;
            case 'week':
                $startDate = $now->copy()->startOfWeek();
                $endDate = $now->copy()->endOfWeek();
                break;
            case 'month':
                $startDate = $now->copy()->startOfMonth();
                $endDate = $now->copy()->endOfMonth();
                break;
            case 'year':
                $startDate = $now->copy()->startOfYear();
                $endDate = $now->copy()->endOfYear();
                break;
            default:
                $startDate = $now->copy()->subDays(30);
                $endDate = $now->copy();
        }
        
        $conversions = $query->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('COUNT(*) as count, SUM(from_amount) as total_from, SUM(to_amount) as total_to, SUM(surcharge_amount) as total_surcharge')
            ->first();
        
        return [
            'count' => (int) ($conversions->count ?? 0),
            'total_from_amount' => (float) ($conversions->total_from ?? 0),
            'total_to_amount' => (float) ($conversions->total_to ?? 0),
            'total_surcharge' => (float) ($conversions->total_surcharge ?? 0),
            'period' => $period,
            'start_date' => $startDate,
            'end_date' => $endDate
        ];
    }
}