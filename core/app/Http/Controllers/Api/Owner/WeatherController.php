<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\HotelSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class WeatherController extends Controller
{
    public function index(Request $request)
    {
        
        $setting = HotelSetting::currentOwner()->when(session()->get('active_hotel_id'), function($q){ $q->where('hotel_id', session()->get('active_hotel_id')); })->first();
        $weather = null;
        $configuredKey = config('services.openweather.key');
        $fallbackKey = function_exists('gs') ? gs('openweather_api_key') : null;
        $apiKey = $configuredKey ?: $fallbackKey;
        if ($setting && $setting->latitude && $setting->longitude && $apiKey) {
            $key = $apiKey;
            $lat = $setting->latitude;
            $lon = $setting->longitude;
            $resp = Http::timeout(8)->get('https://api.openweathermap.org/data/2.5/weather', [
                'lat' => $lat,
                'lon' => $lon,
                'appid' => $key,
                'units' => 'metric'
            ]);
            if ($resp->ok()) { $weather = $resp->json(); }
        }
        return responseSuccess('success', ['Data fetched successfully'], ['setting' => $setting, 'weather' => $weather]);
    }
}
