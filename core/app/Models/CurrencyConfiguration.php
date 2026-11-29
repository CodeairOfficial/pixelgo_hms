<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CurrencyConfiguration extends Model
{
    protected $fillable = [
        'owner_id',
        'default_currency',
        'supported_currencies',
        'auto_update_rates',
        'exchange_rate_provider',
        'api_key',
        'update_frequency_hours',
        'default_surcharge_percentage',
        'round_converted_amounts',
        'rounding_decimals',
        'metadata'
    ];

    protected $casts = [
        'supported_currencies' => 'array',
        'auto_update_rates' => 'boolean',
        'update_frequency_hours' => 'integer',
        'default_surcharge_percentage' => 'decimal:2',
        'round_converted_amounts' => 'boolean',
        'rounding_decimals' => 'integer',
        'metadata' => 'array',
        // Gate item 6 follow-up (2026-11-15): api_key is the
        // exchange-rate provider key. Read/write both go through this
        // model (CurrencyExchangeService / CurrencyController), so the
        // cast decrypts/encrypts transparently. Existing rows are
        // re-encrypted by migration 2026_11_15_000001.
        'api_key' => 'encrypted'
    ];

    /**
     * Relationship with owner
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(Owner::class);
    }

    /**
     * Get default configuration for system
     */
    public static function getSystemDefault(): self
    {
        return self::firstOrCreate(
            ['owner_id' => null],
            [
                'default_currency' => 'USD',
                'supported_currencies' => ['USD', 'EUR', 'GBP', 'INR', 'CAD', 'AUD', 'JPY', 'CNY'],
                'auto_update_rates' => false,
                'exchange_rate_provider' => 'openexchangerates',
                'update_frequency_hours' => 24,
                'default_surcharge_percentage' => 1.5,
                'round_converted_amounts' => true,
                'rounding_decimals' => 2
            ]
        );
    }

    /**
     * Get configuration for owner
     */
    public static function getForOwner(?int $ownerId = null): self
    {
        if ($ownerId) {
            $config = self::where('owner_id', $ownerId)->first();
            if ($config) {
                return $config;
            }
        }
        
        return self::getSystemDefault();
    }

    /**
     * Check if currency is supported
     */
    public function isCurrencySupported(string $currency): bool
    {
        $supported = $this->supported_currencies ?? [];
        return in_array($currency, $supported);
    }

    /**
     * Add supported currency
     */
    public function addSupportedCurrency(string $currency): bool
    {
        $supported = $this->supported_currencies ?? [];
        
        if (!in_array($currency, $supported)) {
            $supported[] = $currency;
            $this->supported_currencies = $supported;
            return $this->save();
        }
        
        return true;
    }

    /**
     * Remove supported currency
     */
    public function removeSupportedCurrency(string $currency): bool
    {
        $supported = $this->supported_currencies ?? [];
        
        if (($key = array_search($currency, $supported)) !== false) {
            unset($supported[$key]);
            $this->supported_currencies = array_values($supported);
            return $this->save();
        }
        
        return true;
    }

    /**
     * Get supported currencies with details
     */
    public function getSupportedCurrenciesWithDetails(): array
    {
        $supported = $this->supported_currencies ?? [];
        $currencies = [];
        
        $currencyDetails = [
            'USD' => ['name' => 'US Dollar', 'symbol' => '$'],
            'EUR' => ['name' => 'Euro', 'symbol' => '€'],
            'GBP' => ['name' => 'British Pound', 'symbol' => '£'],
            'INR' => ['name' => 'Indian Rupee', 'symbol' => '₹'],
            'CAD' => ['name' => 'Canadian Dollar', 'symbol' => 'C$'],
            'AUD' => ['name' => 'Australian Dollar', 'symbol' => 'A$'],
            'JPY' => ['name' => 'Japanese Yen', 'symbol' => '¥'],
            'CNY' => ['name' => 'Chinese Yuan', 'symbol' => '¥'],
        ];
        
        foreach ($supported as $currency) {
            $currencies[$currency] = $currencyDetails[$currency] ?? [
                'name' => $currency,
                'symbol' => $currency
            ];
        }
        
        return $currencies;
    }

    /**
     * Get next update time
     */
    public function getNextUpdateTime(): \DateTime
    {
        return now()->addHours($this->update_frequency_hours);
    }

    /**
     * Check if rates need update
     */
    public function needsRateUpdate(): bool
    {
        if (!$this->auto_update_rates) {
            return false;
        }
        
        $lastUpdate = CurrencyExchangeRate::orderBy('last_updated_at', 'desc')->value('last_updated_at');
        
        if (!$lastUpdate) {
            return true;
        }
        
        $nextUpdate = $lastUpdate->addHours($this->update_frequency_hours);
        return now()->greaterThanOrEqualTo($nextUpdate);
    }

    /**
     * Get provider configuration
     */
    public function getProviderConfig(): array
    {
        $providers = [
            'openexchangerates' => [
                'name' => 'Open Exchange Rates',
                'base_url' => 'https://openexchangerates.org/api/',
                'endpoint' => 'latest.json',
                'requires_key' => true,
                'free_tier_limit' => 1000
            ],
            'fixer' => [
                'name' => 'Fixer',
                'base_url' => 'http://data.fixer.io/api/',
                'endpoint' => 'latest',
                'requires_key' => true,
                'free_tier_limit' => 100
            ],
            'exchangerate-api' => [
                'name' => 'ExchangeRate-API',
                'base_url' => 'https://api.exchangerate-api.com/v4/',
                'endpoint' => 'latest',
                'requires_key' => false,
                'free_tier_limit' => 1500
            ],
            'manual' => [
                'name' => 'Manual Entry',
                'base_url' => null,
                'endpoint' => null,
                'requires_key' => false,
                'free_tier_limit' => null
            ]
        ];
        
        return $providers[$this->exchange_rate_provider] ?? $providers['manual'];
    }
}