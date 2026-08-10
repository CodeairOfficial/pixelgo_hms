<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GeneralSetting;

class CloudflareController extends Controller
{
    public function index()
    {
        $pageTitle = 'Cloudflare Settings';
        $settings = GeneralSetting::first();
        return view('admin.cloudflare.index', compact('pageTitle', 'settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'cloudflare_api_key' => 'required|string',
            'cloudflare_zone_id' => 'required|string',
            'cloudflare_email' => 'required|email',
        ]);

        $settings = GeneralSetting::first();
        $settings->cloudflare_api_key = $request->cloudflare_api_key;
        $settings->cloudflare_zone_id = $request->cloudflare_zone_id;
        $settings->cloudflare_email = $request->cloudflare_email;
        $settings->save();

        $notify[] = ['success', 'Cloudflare settings updated successfully.'];
        return back()->withNotify($notify);
    }

    public function scan(Request $request)
    {
        $request->validate([
            'cloudflare_api_key' => 'required|string',
            'cloudflare_email' => 'required|email',
        ]);

        $apiKey = $request->cloudflare_api_key;
        $email = $request->cloudflare_email;

        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => "https://api.cloudflare.com/client/v4/zones?per_page=50",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => [
                "X-Auth-Email: $email",
                "X-Auth-Key: $apiKey",
                "Content-Type: application/json"
            ],
        ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        if ($err) {
            return response()->json(['success' => false, 'message' => "cURL Error: " . $err]);
        }

        $result = json_decode($response, true);

        if (isset($result['success']) && $result['success']) {
            return response()->json([
                'success' => true,
                'zones' => $result['result']
            ]);
        } else {
            $msg = isset($result['errors'][0]['message']) ? $result['errors'][0]['message'] : 'Unknown Cloudflare API Error';
            return response()->json(['success' => false, 'message' => $msg]);
        }
    }
}
