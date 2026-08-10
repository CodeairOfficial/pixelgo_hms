<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class CloudflareService
{
    protected $apiKey;
    protected $zoneId;
    protected $email;

    public function __construct()
    {
        $settings = gs();
        $this->apiKey = $settings->cloudflare_api_key;
        $this->zoneId = $settings->cloudflare_zone_id;
        $this->email = $settings->cloudflare_email;
    }

    public function createCustomHostname($domain)
    {
        $url = "https://api.cloudflare.com/client/v4/zones/{$this->zoneId}/custom_hostnames";

        $response = Http::withHeaders([
            'X-Auth-Email' => $this->email,
            'X-Auth-Key' => $this->apiKey,
            'Content-Type' => 'application/json',
        ])->post($url, [
            'hostname' => $domain,
            'ssl' => [
                'method' => 'http',
                'type' => 'dv',
                'settings' => [
                    'http2' => 'on',
                    'min_tls_version' => '1.2',
                    'tls_1_3' => 'on',
                    'ciphers' => [
                        "ECDHE-ECDSA-AES128-GCM-SHA256",
                        "ECDHE-RSA-AES128-GCM-SHA256",
                        "ECDHE-ECDSA-AES256-GCM-SHA384",
                        "ECDHE-RSA-AES256-GCM-SHA384",
                        "ECDHE-ECDSA-CHACHA20-POLY1305",
                        "ECDHE-RSA-CHACHA20-POLY1305"
                    ]
                ]
            ]
        ]);

        return $response->json();
    }

    public function getCustomHostnameStatus($hostnameId)
    {
        $url = "https://api.cloudflare.com/client/v4/zones/{$this->zoneId}/custom_hostnames/{$hostnameId}";

        $response = Http::withHeaders([
            'X-Auth-Email' => $this->email,
            'X-Auth-Key' => $this->apiKey,
        ])->get($url);

        return $response->json();
    }
}