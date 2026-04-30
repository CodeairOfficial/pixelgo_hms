<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Services\CurrencyExchangeService;
use App\Models\CurrencyConfiguration;
use App\Models\CurrencyExchangeRate;
use App\Models\CurrencyConversionLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CurrencyController extends Controller
{
    protected $currencyService;

    public function __construct()
    {
        $ownerId = authOwner() ? authOwner()->id : null;
        $this->currencyService = new CurrencyExchangeService($ownerId);
    }

    /**
     * Display currency configuration
     */
    public function index()
    {
        $pageTitle = 'Currency Configuration';
        $config = CurrencyConfiguration::getForOwner(authOwner()->id);
        $rates = CurrencyExchangeRate::active()->get();
        $statistics = $this->currencyService->getConversionStatistics(authOwner()->id, 'month');
        
        $providers = [
            'manual' => 'Manual Entry',
            'openexchangerates' => 'Open Exchange Rates',
            'fixer' => 'Fixer',
            'exchangerate-api' => 'ExchangeRate-API'
        ];
        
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
        
        return view('owner.currency.index', compact(
            'pageTitle', 
            'config', 
            'rates', 
            'statistics',
            'providers',
            'currencyDetails'
        ));
    }

    /**
     * Update currency configuration
     */
    public function updateConfiguration(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'default_currency' => 'required|string|size:3',
            'supported_currencies' => 'required|array|min:1',
            'supported_currencies.*' => 'string|size:3',
            'auto_update_rates' => 'boolean',
            'exchange_rate_provider' => 'required|string',
            'api_key' => 'nullable|string',
            'update_frequency_hours' => 'required|integer|min:1|max:720',
            'default_surcharge_percentage' => 'required|numeric|min:0|max:50',
            'round_converted_amounts' => 'boolean',
            'rounding_decimals' => 'required|integer|min:0|max:8'
        ]);
        
        if ($validator->fails()) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors(),
                ], 422);
            }
            return back()->withErrors($validator)->withInput();
        }
        
        $config = CurrencyConfiguration::firstOrNew(['owner_id' => authOwner()->id]);
        $config->fill($request->only([
            'default_currency',
            'auto_update_rates',
            'exchange_rate_provider',
            'api_key',
            'update_frequency_hours',
            'default_surcharge_percentage',
            'round_converted_amounts',
            'rounding_decimals'
        ]));
        
        $config->supported_currencies = $request->supported_currencies;
        $config->save();
        
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'message' => 'Currency configuration updated successfully',
                'data' => $config,
            ]);
        }
        
        $notify[] = ['success', 'Currency configuration updated successfully'];
        return back()->withNotify($notify);
    }

    /**
     * Update exchange rate manually
     */
    public function updateRate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'base_currency' => 'required|string|size:3',
            'target_currency' => 'required|string|size:3',
            'exchange_rate' => 'required|numeric|gt:0',
            'surcharge_percentage' => 'nullable|numeric|min:0|max:50'
        ]);
        
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }
        
        $rate = CurrencyExchangeRate::updateOrCreate(
            [
                'base_currency' => $request->base_currency,
                'target_currency' => $request->target_currency
            ],
            [
                'exchange_rate' => $request->exchange_rate,
                'inverse_rate' => 1 / $request->exchange_rate,
                'source' => 'manual',
                'last_updated_at' => now(),
                'is_active' => true,
                'surcharge_percentage' => $request->surcharge_percentage ?? 0
            ]
        );
        
        // Clear cache
        \Illuminate\Support\Facades\Cache::tags(['exchange_rates'])->flush();
        
        return response()->json([
            'success' => true,
            'message' => 'Exchange rate updated successfully',
            'rate' => $rate
        ]);
    }

    /**
     * Convert currency
     */
    public function convert(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|gt:0',
            'from_currency' => 'required|string|size:3',
            'to_currency' => 'required|string|size:3',
            'with_surcharge' => 'boolean',
            'log_conversion' => 'boolean'
        ]);
        
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }
        
        try {
            $result = $this->currencyService->convert(
                $request->amount,
                $request->from_currency,
                $request->to_currency,
                [
                    'with_surcharge' => $request->boolean('with_surcharge', true),
                    'log_conversion' => $request->boolean('log_conversion', true),
                    'owner_id' => authOwner()->id,
                    'conversion_type' => 'manual'
                ]
            );
            
            return response()->json([
                'success' => true,
                'data' => $result
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Update rates from provider
     */
    public function updateRatesFromProvider()
    {
        try {
            $success = $this->currencyService->updateExchangeRates();
            
            if ($success) {
                $notify[] = ['success', 'Exchange rates updated successfully from provider'];
            } else {
                $notify[] = ['error', 'Failed to update exchange rates'];
            }
            
        } catch (\Exception $e) {
            $notify[] = ['error', $e->getMessage()];
        }
        
        return back()->withNotify($notify);
    }

    /**
     * Get conversion history
     */
    public function conversionHistory(Request $request)
    {
        $pageTitle = 'Currency Conversion History';
        
        $query = CurrencyConversionLog::with(['owner', 'booking', 'transaction'])
            ->where('owner_id', authOwner()->id)
            ->latest();
        
        // Apply filters
        if ($request->has('from_currency')) {
            $query->where('from_currency', $request->from_currency);
        }
        
        if ($request->has('to_currency')) {
            $query->where('to_currency', $request->to_currency);
        }
        
        if ($request->has('conversion_type')) {
            $query->where('conversion_type', $request->conversion_type);
        }
        
        if ($request->has('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->has('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $conversions = $query->paginate(20);
        
        $currencies = CurrencyConfiguration::getForOwner(authOwner()->id)->supported_currencies ?? [];
        
        return view('owner.currency.history', compact('pageTitle', 'conversions', 'currencies'));
    }

    /**
     * Get exchange rate statistics
     */
    public function statistics()
    {
        $pageTitle = 'Currency Statistics';
        
        $config = CurrencyConfiguration::getForOwner(authOwner()->id);
        $rates = CurrencyExchangeRate::active()->get();
        
        // Daily statistics
        $dailyStats = CurrencyConversionLog::where('owner_id', authOwner()->id)
            ->whereDate('created_at', today())
            ->selectRaw('COUNT(*) as count, SUM(from_amount) as total_from, SUM(to_amount) as total_to, SUM(surcharge_amount) as total_surcharge')
            ->first();
        
        // Monthly statistics
        $monthlyStats = CurrencyConversionLog::where('owner_id', authOwner()->id)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->selectRaw('COUNT(*) as count, SUM(from_amount) as total_from, SUM(to_amount) as total_to, SUM(surcharge_amount) as total_surcharge')
            ->first();
        
        // Top currency pairs
        $topPairs = CurrencyConversionLog::where('owner_id', authOwner()->id)
            ->selectRaw('CONCAT(from_currency, " → ", to_currency) as pair, COUNT(*) as count, SUM(from_amount) as total_from')
            ->groupBy('from_currency', 'to_currency')
            ->orderByDesc('count')
            ->limit(10)
            ->get();
        
        return view('owner.currency.statistics', compact(
            'pageTitle',
            'config',
            'rates',
            'dailyStats',
            'monthlyStats',
            'topPairs'
        ));
    }

    /**
     * Bulk convert currencies
     */
    public function bulkConvert(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'conversions' => 'required|array|min:1|max:50',
            'conversions.*.amount' => 'required|numeric|gt:0',
            'conversions.*.from_currency' => 'required|string|size:3',
            'conversions.*.to_currency' => 'required|string|size:3'
        ]);
        
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }
        
        $results = $this->currencyService->bulkConvert($request->conversions, [
            'owner_id' => authOwner()->id,
            'conversion_type' => 'bulk'
        ]);
        
        return response()->json([
            'success' => true,
            'results' => $results
        ]);
    }

    /**
     * Get available currencies
     */
    public function getCurrencies()
    {
        $config = CurrencyConfiguration::getForOwner(authOwner()->id);
        $currencies = $config->getSupportedCurrenciesWithDetails();
        
        return response()->json([
            'success' => true,
            'currencies' => $currencies,
            'default_currency' => $config->default_currency
        ]);
    }

    /**
     * Get exchange rates
     */
    public function getRates()
    {
        $rates = $this->currencyService->getAllRates();
        
        return response()->json([
            'success' => true,
            'rates' => $rates
        ]);
    }
}