<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Services\CurrencyExchangeService;
use App\Models\CurrencyConfiguration;
use App\Models\CurrencyExchangeRate;
use App\Models\CurrencyConversionLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class CurrencyController extends Controller
{
    protected $currencyService;

    public function __construct()
    {
        $owner = auth()->user();
        $ownerId = $owner ? $owner->id : null;
        $this->currencyService = new CurrencyExchangeService($ownerId);
    }

    /**
     * Get currency configuration and supported currencies
     */
    public function index(Request $request)
    {
        $owner = auth()->user();
        
        if (!$owner) {
            return responseError('authentication_required', 'Please login as owner to view currency configuration');
        }

        $config = CurrencyConfiguration::getForOwner($owner->id);
        $rates = CurrencyExchangeRate::active()->get();
        $statistics = $this->currencyService->getConversionStatistics($owner->id, 'month');
        
        $supportedCurrencies = $config->getSupportedCurrenciesWithDetails();
        $allCurrencies = $this->getAllCurrencies();
        
        $notify = 'Currency configuration loaded successfully';
        
        return responseSuccess('currency_configuration', $notify, [
            'configuration' => [
                'id' => $config->id,
                'default_currency' => $config->default_currency,
                'provider' => $config->provider,
                'api_key' => $config->api_key ? '••••••••' : null,
                'auto_update' => $config->auto_update,
                'update_frequency' => $config->update_frequency,
                'last_updated' => $config->last_updated,
                'next_update' => $config->getNextUpdateTime(),
                'needs_update' => $config->needsRateUpdate(),
            ],
            'supported_currencies' => $supportedCurrencies,
            'available_currencies' => $allCurrencies,
            'exchange_rates' => $rates->map(function($rate) {
                return [
                    'from_currency' => $rate->from_currency,
                    'to_currency' => $rate->to_currency,
                    'rate' => $rate->rate,
                    'inverse_rate' => $rate->inverse_rate,
                    'last_updated' => $rate->updated_at,
                    'provider' => $rate->provider,
                ];
            }),
            'statistics' => $statistics,
            'providers' => [
                'manual' => 'Manual Entry',
                'openexchangerates' => 'Open Exchange Rates',
                'fixer' => 'Fixer',
                'exchangerate-api' => 'ExchangeRate-API',
            ],
        ]);
    }

    /**
     * Get current exchange rates
     */
    public function exchangeRates(Request $request)
    {
        $owner = Auth::guard('owner_api')->user();
        
        if (!$owner) {
            return responseError('authentication_required', 'Please login as owner to view exchange rates');
        }

        $baseCurrency = $request->get('base_currency', 'USD');
        $targetCurrencies = $request->get('target_currencies');
        
        $rates = $this->currencyService->getAllRates();
        
        // Filter by base currency if specified
        if ($baseCurrency && isset($rates[$baseCurrency])) {
            $filteredRates = [];
            foreach ($rates[$baseCurrency] as $target => $rate) {
                if (!$targetCurrencies || in_array($target, (array)$targetCurrencies)) {
                    $filteredRates[$target] = $rate;
                }
            }
            $rates = [$baseCurrency => $filteredRates];
        }
        
        // Filter target currencies if specified
        if ($targetCurrencies && is_array($targetCurrencies)) {
            foreach ($rates as $base => &$targetRates) {
                $targetRates = array_intersect_key($targetRates, array_flip($targetCurrencies));
            }
        }
        
        $config = CurrencyConfiguration::getForOwner($owner->id);
        
        $notify = 'Exchange rates loaded successfully';
        
        return responseSuccess('exchange_rates', $notify, [
            'rates' => $rates,
            'base_currency' => $baseCurrency,
            'last_updated' => $config->last_updated,
            'provider' => $config->provider,
            'total_currencies' => count($rates[$baseCurrency] ?? []),
        ]);
    }

    /**
     * Convert currency
     */
    public function convert(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:0.01',
            'from_currency' => 'required|string|size:3',
            'to_currency' => 'required|string|size:3',
            'date' => 'nullable|date',
            'round' => 'nullable|boolean',
            'precision' => 'nullable|integer|min:0|max:8',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $owner = Auth::guard('owner_api')->user();
        
        if (!$owner) {
            return responseError('authentication_required', 'Please login as owner to convert currency');
        }

        $config = CurrencyConfiguration::getForOwner($owner->id);
        
        // Check if currencies are supported
        if (!$config->isCurrencySupported($request->from_currency)) {
            return responseError('currency_not_supported', "Currency {$request->from_currency} is not supported");
        }
        
        if (!$config->isCurrencySupported($request->to_currency)) {
            return responseError('currency_not_supported', "Currency {$request->to_currency} is not supported");
        }

        $options = [
            'date' => $request->date,
            'round' => $request->round ?? true,
            'precision' => $request->precision ?? 2,
        ];

        $result = $this->currencyService->convert(
            $request->amount,
            $request->from_currency,
            $request->to_currency,
            $options
        );

        if (!$result) {
            return responseError('conversion_failed', 'Currency conversion failed. Please try again.');
        }

        // Log the conversion (S5: currency_conversion_logs has
        // from_amount / to_amount / exchange_rate, not amount / rate /
        // converted_amount; provider lives in metadata).
        CurrencyConversionLog::create([
            'owner_id' => $owner->id,
            'from_amount' => $request->amount,
            'from_currency' => $request->from_currency,
            'to_currency' => $request->to_currency,
            'exchange_rate' => $result['rate'],
            'to_amount' => $result['converted_amount'],
            'total_converted' => $result['converted_amount'],
            'metadata' => [
                'provider' => $config->provider,
                'request' => $request->all(),
                'options' => $options,
            ],
        ]);

        $notify = 'Currency converted successfully';
        
        return responseSuccess('currency_converted', $notify, [
            'conversion' => [
                'amount' => getAmount($request->amount),
                'from_currency' => $request->from_currency,
                'to_currency' => $request->to_currency,
                'rate' => $result['rate'],
                'converted_amount' => getAmount($result['converted_amount']),
                'inverse_rate' => $result['inverse_rate'],
                'provider' => $result['provider'],
                'timestamp' => $result['timestamp'],
                'formatted' => [
                    'original' => $this->formatCurrency($request->amount, $request->from_currency),
                    'converted' => $this->formatCurrency($result['converted_amount'], $request->to_currency),
                ],
            ],
        ]);
    }

    /**
     * Update exchange rates from provider
     */
    public function updateRates(Request $request)
    {
        $owner = Auth::guard('owner_api')->user();
        
        if (!$owner) {
            return responseError('authentication_required', 'Please login as owner to update exchange rates');
        }

        $config = CurrencyConfiguration::getForOwner($owner->id);
        
        if ($config->provider === 'manual') {
            return responseError('manual_provider', 'Cannot update rates with manual provider. Please switch to an API provider.');
        }

        if (!$config->api_key) {
            return responseError('api_key_missing', 'API key is required for automatic rate updates');
        }

        $force = $request->get('force', false);
        
        if (!$force && !$config->needsRateUpdate()) {
            return responseSuccess('rates_up_to_date', 'Exchange rates are already up to date', [
                'last_updated' => $config->last_updated,
                'next_update' => $config->getNextUpdateTime(),
            ]);
        }

        $result = $this->currencyService->updateExchangeRates();
        
        if ($result) {
            $config->refresh();
            $rates = CurrencyExchangeRate::active()->get();
            
            $notify = 'Exchange rates updated successfully';
            
            return responseSuccess('rates_updated', $notify, [
                'success' => true,
                'updated_at' => now()->toDateTimeString(),
                'rates_updated' => $rates->count(),
                'provider' => $config->provider,
                'next_update' => $config->getNextUpdateTime(),
                'sample_rates' => $rates->take(5)->map(function($rate) {
                    return [
                        'from' => $rate->from_currency,
                        'to' => $rate->to_currency,
                        'rate' => $rate->rate,
                    ];
                }),
            ]);
        } else {
            return responseError('update_failed', 'Failed to update exchange rates. Please check your API key and try again.');
        }
    }

    /**
     * Helper methods
     */
    
    private function getAllCurrencies()
    {
        return [
            'USD' => ['name' => 'US Dollar', 'symbol' => '$', 'country' => 'United States'],
            'EUR' => ['name' => 'Euro', 'symbol' => '€', 'country' => 'European Union'],
            'GBP' => ['name' => 'British Pound', 'symbol' => '£', 'country' => 'United Kingdom'],
            'JPY' => ['name' => 'Japanese Yen', 'symbol' => '¥', 'country' => 'Japan'],
            'CAD' => ['name' => 'Canadian Dollar', 'symbol' => 'C$', 'country' => 'Canada'],
            'AUD' => ['name' => 'Australian Dollar', 'symbol' => 'A$', 'country' => 'Australia'],
            'CHF' => ['name' => 'Swiss Franc', 'symbol' => 'CHF', 'country' => 'Switzerland'],
            'CNY' => ['name' => 'Chinese Yuan', 'symbol' => '¥', 'country' => 'China'],
            'INR' => ['name' => 'Indian Rupee', 'symbol' => '₹', 'country' => 'India'],
            'SGD' => ['name' => 'Singapore Dollar', 'symbol' => 'S$', 'country' => 'Singapore'],
            'MYR' => ['name' => 'Malaysian Ringgit', 'symbol' => 'RM', 'country' => 'Malaysia'],
            'THB' => ['name' => 'Thai Baht', 'symbol' => '฿', 'country' => 'Thailand'],
            'IDR' => ['name' => 'Indonesian Rupiah', 'symbol' => 'Rp', 'country' => 'Indonesia'],
            'PHP' => ['name' => 'Philippine Peso', 'symbol' => '₱', 'country' => 'Philippines'],
            'KRW' => ['name' => 'South Korean Won', 'symbol' => '₩', 'country' => 'South Korea'],
            'VND' => ['name' => 'Vietnamese Dong', 'symbol' => '₫', 'country' => 'Vietnam'],
            'AED' => ['name' => 'UAE Dirham', 'symbol' => 'د.إ', 'country' => 'United Arab Emirates'],
            'SAR' => ['name' => 'Saudi Riyal', 'symbol' => 'ر.س', 'country' => 'Saudi Arabia'],
            'QAR' => ['name' => 'Qatari Riyal', 'symbol' => 'ر.ق', 'country' => 'Qatar'],
            'OMR' => ['name' => 'Omani Rial', 'symbol' => 'ر.ع.', 'country' => 'Oman'],
            'KWD' => ['name' => 'Kuwaiti Dinar', 'symbol' => 'د.ك', 'country' => 'Kuwait'],
            'BHD' => ['name' => 'Bahraini Dinar', 'symbol' => '.د.ب', 'country' => 'Bahrain'],
            'EGP' => ['name' => 'Egyptian Pound', 'symbol' => 'ج.م', 'country' => 'Egypt'],
            'ZAR' => ['name' => 'South African Rand', 'symbol' => 'R', 'country' => 'South Africa'],
            'NGN' => ['name' => 'Nigerian Naira', 'symbol' => '₦', 'country' => 'Nigeria'],
            'KES' => ['name' => 'Kenyan Shilling', 'symbol' => 'KSh', 'country' => 'Kenya'],
            'GHS' => ['name' => 'Ghanaian Cedi', 'symbol' => '₵', 'country' => 'Ghana'],
            'MXN' => ['name' => 'Mexican Peso', 'symbol' => '$', 'country' => 'Mexico'],
            'BRL' => ['name' => 'Brazilian Real', 'symbol' => 'R$', 'country' => 'Brazil'],
            'ARS' => ['name' => 'Argentine Peso', 'symbol' => '$', 'country' => 'Argentina'],
            'CLP' => ['name' => 'Chilean Peso', 'symbol' => '$', 'country' => 'Chile'],
            'COP' => ['name' => 'Colombian Peso', 'symbol' => '$', 'country' => 'Colombia'],
            'PEN' => ['name' => 'Peruvian Sol', 'symbol' => 'S/', 'country' => 'Peru'],
            'UYU' => ['name' => 'Uruguayan Peso', 'symbol' => '$', 'country' => 'Uruguay'],
            'RUB' => ['name' => 'Russian Ruble', 'symbol' => '₽', 'country' => 'Russia'],
            'TRY' => ['name' => 'Turkish Lira', 'symbol' => '₺', 'country' => 'Turkey'],
            'HUF' => ['name' => 'Hungarian Forint', 'symbol' => 'Ft', 'country' => 'Hungary'],
            'CZK' => ['name' => 'Czech Koruna', 'symbol' => 'Kč', 'country' => 'Czech Republic'],
            'PLN' => ['name' => 'Polish Złoty', 'symbol' => 'zł', 'country' => 'Poland'],
            'RON' => ['name' => 'Romanian Leu', 'symbol' => 'lei', 'country' => 'Romania'],
            'BGN' => ['name' => 'Bulgarian Lev', 'symbol' => 'лв', 'country' => 'Bulgaria'],
            'HRK' => ['name' => 'Croatian Kuna', 'symbol' => 'kn', 'country' => 'Croatia'],
            'SEK' => ['name' => 'Swedish Krona', 'symbol' => 'kr', 'country' => 'Sweden'],
            'NOK' => ['name' => 'Norwegian Krone', 'symbol' => 'kr', 'country' => 'Norway'],
            'DKK' => ['name' => 'Danish Krone', 'symbol' => 'kr', 'country' => 'Denmark'],
            'ISK' => ['name' => 'Icelandic Króna', 'symbol' => 'kr', 'country' => 'Iceland'],
            'HKD' => ['name' => 'Hong Kong Dollar', 'symbol' => 'HK$', 'country' => 'Hong Kong'],
            'TWD' => ['name' => 'New Taiwan Dollar', 'symbol' => 'NT$', 'country' => 'Taiwan'],
            'NZD' => ['name' => 'New Zealand Dollar', 'symbol' => 'NZ$', 'country' => 'New Zealand'],
            'FJD' => ['name' => 'Fijian Dollar', 'symbol' => 'FJ$', 'country' => 'Fiji'],
            'XPF' => ['name' => 'CFP Franc', 'symbol' => '₣', 'country' => 'French Pacific Territories'],
        ];
    }

    private function formatCurrency($amount, $currency)
    {
        $symbols = [
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            'JPY' => '¥',
            'CAD' => 'C$',
            'AUD' => 'A$',
            'INR' => '₹',
            'CNY' => '¥',
            'RUB' => '₽',
            'TRY' => '₺',
            'KRW' => '₩',
            'THB' => '฿',
            'PHP' => '₱',
            'VND' => '₫',
            'IDR' => 'Rp',
            'MYR' => 'RM',
            'SGD' => 'S$',
            'HKD' => 'HK$',
            'NZD' => 'NZ$',
            'ZAR' => 'R',
            'BRL' => 'R$',
            'MXN' => '$',
            'ARS' => '$',
            'CLP' => '$',
            'COP' => '$',
            'PEN' => 'S/',
            'UYU' => '$',
        ];
        
        $symbol = $symbols[$currency] ?? $currency . ' ';
        $formattedAmount = number_format($amount, 2);
        
        // Some currencies put symbol after amount
        $afterSymbol = in_array($currency, ['EUR', 'GBP', 'RUB', 'TRY', 'BRL', 'MXN', 'ARS', 'CLP', 'COP', 'UYU']);
        
        if ($afterSymbol) {
            return $formattedAmount . ' ' . $symbol;
        } else {
            return $symbol . $formattedAmount;
        }
    }
}