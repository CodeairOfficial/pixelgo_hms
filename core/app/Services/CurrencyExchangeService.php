<?php

namespace App\Services;

use App\Models\CurrencyExchangeRate;
use App\Models\CurrencyConfiguration;
use App\Models\CurrencyConversionLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class CurrencyExchangeService
{
    protected $config;
    protected $providerConfig;

    public function __construct(?int $ownerId = null)
    {
        $this->config = CurrencyConfiguration::getForOwner($ownerId);
        $this->providerConfig = $this->config->getProviderConfig();
    }

    /**
     * Convert amount from one currency to another
     */
    public function convert(float $amount, string $fromCurrency, string $toCurrency, array $options = []): ?array
    {
        // Check if currencies are supported
        if (!$this->config->isCurrencySupported($fromCurrency) || !$this->config->isCurrencySupported($toCurrency)) {
            throw new \Exception("One or both currencies are not supported");
        }

        // Same currency conversion
        if ($fromCurrency === $toCurrency) {
            return [
                'from_amount' => $amount,
                'to_amount' => $amount,
                'exchange_rate' => 1.0,
                'surcharge_amount' => 0,
                'total_converted' => $amount,
                'from_currency' => $fromCurrency,
                'to_currency' => $toCurrency
            ];
        }

        // Get exchange rate
        $withSurcharge = $options['with_surcharge'] ?? true;
        $rate = CurrencyExchangeRate::getRate($fromCurrency, $toCurrency, $withSurcharge);
        
        if ($rate === null) {
            // Try to fetch fresh rates if auto-update is enabled
            if ($this->config->auto_update_rates && $this->config->exchange_rate_provider !== 'manual') {
                $this->updateExchangeRates();
                $rate = CurrencyExchangeRate::getRate($fromCurrency, $toCurrency, $withSurcharge);
            }
            
            if ($rate === null) {
                throw new \Exception("Exchange rate not available for {$fromCurrency} to {$toCurrency}");
            }
        }

        // Calculate conversion
        $convertedAmount = $amount * $rate;
        
        // Apply rounding if enabled
        if ($this->config->round_converted_amounts) {
            $convertedAmount = round($convertedAmount, $this->config->rounding_decimals);
        }

        // Calculate surcharge
        $surchargeAmount = 0;
        if ($withSurcharge) {
            $baseRate = CurrencyExchangeRate::getRate($fromCurrency, $toCurrency, false);
            if ($baseRate) {
                $amountWithoutSurcharge = $amount * $baseRate;
                $surchargeAmount = $convertedAmount - $amountWithoutSurcharge;
            }
        }

        $result = [
            'from_amount' => $amount,
            'to_amount' => $convertedAmount,
            'exchange_rate' => $rate,
            'surcharge_amount' => $surchargeAmount,
            'total_converted' => $convertedAmount,
            'from_currency' => $fromCurrency,
            'to_currency' => $toCurrency,
            'rate_source' => 'cache'
        ];

        // Log conversion if requested
        if ($options['log_conversion'] ?? true) {
            $logData = array_merge($result, [
                'owner_id' => $options['owner_id'] ?? null,
                'booking_id' => $options['booking_id'] ?? null,
                'transaction_id' => $options['transaction_id'] ?? null,
                'conversion_type' => $options['conversion_type'] ?? 'manual',
                'metadata' => $options['metadata'] ?? []
            ]);
            
            CurrencyConversionLog::logConversion($logData);
        }

        return $result;
    }

    /**
     * Update exchange rates from provider
     */
    public function updateExchangeRates(): bool
    {
        if ($this->config->exchange_rate_provider === 'manual') {
            return false;
        }

        try {
            $rates = $this->fetchRatesFromProvider();
            
            if (empty($rates)) {
                return false;
            }

            $baseCurrency = $this->getBaseCurrencyFromProvider();
            $supportedCurrencies = $this->config->supported_currencies ?? [];
            
            // Update rates for supported currencies
            foreach ($supportedCurrencies as $currency) {
                if ($currency === $baseCurrency) {
                    continue;
                }
                
                if (isset($rates[$currency])) {
                    $rate = $rates[$currency];
                    $inverseRate = 1 / $rate;
                    
                    CurrencyExchangeRate::updateOrCreate(
                        [
                            'base_currency' => $baseCurrency,
                            'target_currency' => $currency
                        ],
                        [
                            'exchange_rate' => $rate,
                            'inverse_rate' => $inverseRate,
                            'source' => $this->config->exchange_rate_provider,
                            'last_updated_at' => now(),
                            'next_update_at' => $this->config->getNextUpdateTime(),
                            'is_active' => true,
                            'surcharge_percentage' => $this->config->default_surcharge_percentage
                        ]
                    );
                }
            }

            // Clear cache
            Cache::tags(['exchange_rates'])->flush();
            
            Log::info('Exchange rates updated successfully', [
                'provider' => $this->config->exchange_rate_provider,
                'base_currency' => $baseCurrency,
                'rates_updated' => count($rates)
            ]);
            
            return true;
            
        } catch (\Exception $e) {
            Log::error('Failed to update exchange rates', [
                'provider' => $this->config->exchange_rate_provider,
                'error' => $e->getMessage()
            ]);
            
            return false;
        }
    }

    /**
     * Fetch rates from provider
     */
    protected function fetchRatesFromProvider(): array
    {
        $provider = $this->config->exchange_rate_provider;
        $apiKey = $this->config->api_key;
        
        switch ($provider) {
            case 'openexchangerates':
                return $this->fetchFromOpenExchangeRates($apiKey);
                
            case 'fixer':
                return $this->fetchFromFixer($apiKey);
                
            case 'exchangerate-api':
                return $this->fetchFromExchangeRateAPI($apiKey);
                
            default:
                throw new \Exception("Unsupported provider: {$provider}");
        }
    }

    /**
     * Fetch rates from Open Exchange Rates
     */
    protected function fetchFromOpenExchangeRates(string $apiKey): array
    {
        $response = Http::get("https://openexchangerates.org/api/latest.json", [
            'app_id' => $apiKey,
            'base' => 'USD'
        ]);
        
        if ($response->failed()) {
            throw new \Exception("Open Exchange Rates API error: " . $response->body());
        }
        
        $data = $response->json();
        return $data['rates'] ?? [];
    }

    /**
     * Fetch rates from Fixer
     */
    protected function fetchFromFixer(string $apiKey): array
    {
        $response = Http::get("http://data.fixer.io/api/latest", [
            'access_key' => $apiKey,
            'base' => 'EUR'
        ]);
        
        if ($response->failed()) {
            throw new \Exception("Fixer API error: " . $response->body());
        }
        
        $data = $response->json();
        return $data['rates'] ?? [];
    }

    /**
     * Fetch rates from ExchangeRate-API
     */
    protected function fetchFromExchangeRateAPI(?string $apiKey = null): array
    {
        $url = "https://api.exchangerate-api.com/v4/latest/USD";
        
        $response = Http::get($url);
        
        if ($response->failed()) {
            throw new \Exception("ExchangeRate-API error: " . $response->body());
        }
        
        $data = $response->json();
        return $data['rates'] ?? [];
    }

    /**
     * Get base currency from provider
     */
    protected function getBaseCurrencyFromProvider(): string
    {
        $provider = $this->config->exchange_rate_provider;
        
        switch ($provider) {
            case 'openexchangerates':
            case 'exchangerate-api':
                return 'USD';
            case 'fixer':
                return 'EUR';
            default:
                return 'USD';
        }
    }

    /**
     * Get historical rates
     */
    public function getHistoricalRates(string $date, string $baseCurrency = 'USD'): array
    {
        $cacheKey = "historical_rates_{$date}_{$baseCurrency}";
        
        return Cache::remember($cacheKey, 86400, function () use ($date, $baseCurrency) {
            if ($this->config->exchange_rate_provider === 'openexchangerates') {
                $response = Http::get("https://openexchangerates.org/api/historical/{$date}.json", [
                    'app_id' => $this->config->api_key,
                    'base' => $baseCurrency
                ]);
                
                if ($response->successful()) {
                    $data = $response->json();
                    return $data['rates'] ?? [];
                }
            }
            
            return [];
        });
    }

    /**
     * Get conversion statistics
     */
    public function getConversionStatistics(?int $ownerId = null, string $period = 'month'): array
    {
        return CurrencyConversionLog::getTotalConversions($period, $ownerId);
    }

    /**
     * Get all available rates
     */
    public function getAllRates(): array
    {
        $rates = CurrencyExchangeRate::active()
            ->with(['baseCurrency', 'targetCurrency'])
            ->get()
            ->map(function ($rate) {
                return [
                    'id' => $rate->id,
                    'pair' => "{$rate->base_currency}/{$rate->target_currency}",
                    'rate' => (float) $rate->exchange_rate,
                    'effective_rate' => $rate->effective_rate,
                    'surcharge_percentage' => (float) $rate->surcharge_percentage,
                    'last_updated' => $rate->last_updated_at,
                    'source' => $rate->source,
                    'is_active' => $rate->is_active
                ];
            })
            ->toArray();
        
        return $rates;
    }

    /**
     * Bulk convert multiple amounts
     */
    public function bulkConvert(array $conversions, array $options = []): array
    {
        $results = [];
        
        foreach ($conversions as $index => $conversion) {
            try {
                $result = $this->convert(
                    $conversion['amount'],
                    $conversion['from_currency'],
                    $conversion['to_currency'],
                    array_merge($options, $conversion['options'] ?? [])
                );
                
                $results[$index] = [
                    'success' => true,
                    'data' => $result
                ];
            } catch (\Exception $e) {
                $results[$index] = [
                    'success' => false,
                    'error' => $e->getMessage()
                ];
            }
        }
        
        return $results;
    }
}