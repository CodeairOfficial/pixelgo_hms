<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class CurrencyExchangeRate extends Model
{
    protected $fillable = [
        'base_currency',
        'target_currency',
        'exchange_rate',
        'inverse_rate',
        'source',
        'last_updated_at',
        'next_update_at',
        'is_active',
        'surcharge_percentage',
        'metadata'
    ];

    protected $casts = [
        'exchange_rate' => 'decimal:8',
        'inverse_rate' => 'decimal:8',
        'surcharge_percentage' => 'decimal:2',
        'is_active' => 'boolean',
        'last_updated_at' => 'datetime',
        'next_update_at' => 'datetime',
        'metadata' => 'array'
    ];

    /**
     * Get the cached exchange rate for a currency pair
     */
    public static function getRate(string $fromCurrency, string $toCurrency, bool $withSurcharge = true): ?float
    {
        $cacheKey = "exchange_rate_{$fromCurrency}_{$toCurrency}";
        
        return Cache::remember($cacheKey, 3600, function () use ($fromCurrency, $toCurrency, $withSurcharge) {
            // Direct rate
            $rate = self::where('base_currency', $fromCurrency)
                ->where('target_currency', $toCurrency)
                ->where('is_active', true)
                ->value('exchange_rate');
            
            if ($rate) {
                if ($withSurcharge) {
                    $surcharge = self::where('base_currency', $fromCurrency)
                        ->where('target_currency', $toCurrency)
                        ->where('is_active', true)
                        ->value('surcharge_percentage') ?? 0;
                    
                    $rate = $rate * (1 + ($surcharge / 100));
                }
                return (float) $rate;
            }
            
            // Try inverse rate
            $inverseRate = self::where('base_currency', $toCurrency)
                ->where('target_currency', $fromCurrency)
                ->where('is_active', true)
                ->value('inverse_rate');
            
            if ($inverseRate) {
                $rate = 1 / (float) $inverseRate;
                if ($withSurcharge) {
                    $surcharge = self::where('base_currency', $toCurrency)
                        ->where('target_currency', $fromCurrency)
                        ->where('is_active', true)
                        ->value('surcharge_percentage') ?? 0;
                    
                    $rate = $rate * (1 + ($surcharge / 100));
                }
                return (float) $rate;
            }
            
            // Try USD as intermediate currency
            $usdToFrom = self::where('base_currency', 'USD')
                ->where('target_currency', $fromCurrency)
                ->where('is_active', true)
                ->value('exchange_rate');
            
            $usdToTo = self::where('base_currency', 'USD')
                ->where('target_currency', $toCurrency)
                ->where('is_active', true)
                ->value('exchange_rate');
            
            if ($usdToFrom && $usdToTo) {
                $rate = (float) $usdToTo / (float) $usdToFrom;
                if ($withSurcharge) {
                    // Apply average surcharge
                    $surchargeFrom = self::where('base_currency', 'USD')
                        ->where('target_currency', $fromCurrency)
                        ->where('is_active', true)
                        ->value('surcharge_percentage') ?? 0;
                    
                    $surchargeTo = self::where('base_currency', 'USD')
                        ->where('target_currency', $toCurrency)
                        ->where('is_active', true)
                        ->value('surcharge_percentage') ?? 0;
                    
                    $avgSurcharge = ($surchargeFrom + $surchargeTo) / 2;
                    $rate = $rate * (1 + ($avgSurcharge / 100));
                }
                return (float) $rate;
            }
            
            return null;
        });
    }

    /**
     * Convert amount from one currency to another
     */
    public static function convert(float $amount, string $fromCurrency, string $toCurrency, bool $withSurcharge = true): ?float
    {
        $rate = self::getRate($fromCurrency, $toCurrency, $withSurcharge);
        
        if ($rate === null) {
            return null;
        }
        
        return $amount * $rate;
    }

    /**
     * Check if rate needs update
     */
    public function needsUpdate(): bool
    {
        if (!$this->next_update_at) {
            return false;
        }
        
        return now()->greaterThanOrEqualTo($this->next_update_at);
    }

    /**
     * Get display rate with currency symbols
     */
    public function getDisplayRateAttribute(): string
    {
        return "1 {$this->base_currency} = {$this->exchange_rate} {$this->target_currency}";
    }

    /**
     * Get effective rate with surcharge
     */
    public function getEffectiveRateAttribute(): float
    {
        $rate = (float) $this->exchange_rate;
        $surcharge = (float) $this->surcharge_percentage;
        
        return $rate * (1 + ($surcharge / 100));
    }

    /**
     * Scope for active rates
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for base currency
     */
    public function scopeBaseCurrency($query, $currency)
    {
        return $query->where('base_currency', $currency);
    }

    /**
     * Scope for target currency
     */
    public function scopeTargetCurrency($query, $currency)
    {
        return $query->where('target_currency', $currency);
    }
}