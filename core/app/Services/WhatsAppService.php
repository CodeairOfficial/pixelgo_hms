<?php

namespace App\Services;

use App\Models\WhatsAppSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    protected $setting;
    protected $baseUrl = 'https://graph.facebook.com/v17.0';

    public function __construct()
    {
        $this->setting = WhatsAppSetting::currentOwner()->first();
    }

    /**
     * Send a template message
     *
     * @param string $to Recipient phone number with country code
     * @param string $templateName Name of the template
     * @param string $languageCode Language code (e.g. 'en_US')
     * @param array $components Components for the template
     * @return bool
     */
    public function sendTemplateMessage($to, $templateName, $languageCode = 'en_US', $components = [])
    {
        if (!$this->setting || !$this->setting->access_token || !$this->setting->phone_number_id) {
            Log::warning('WhatsApp settings not configured or incomplete.');
            return false;
        }

        $url = "{$this->baseUrl}/{$this->setting->phone_number_id}/messages";

        try {
            $response = Http::withToken($this->setting->access_token)
                ->post($url, [
                    'messaging_product' => 'whatsapp',
                    'to' => $to,
                    'type' => 'template',
                    'template' => [
                        'name' => $templateName,
                        'language' => [
                            'code' => $languageCode
                        ],
                        'components' => $components
                    ]
                ]);

            if ($response->successful()) {
                Log::info("WhatsApp message sent to {$to}");
                return true;
            } else {
                Log::error("WhatsApp API Error: " . $response->body());
                return false;
            }
        } catch (\Exception $e) {
            Log::error("WhatsApp Exception: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Send a text message (requires user initiated conversation window usually)
     *
     * @param string $to
     * @param string $message
     * @return bool
     */
    public function sendTextMessage($to, $message)
    {
        if (!$this->setting || !$this->setting->access_token || !$this->setting->phone_number_id) {
            return false;
        }

        $url = "{$this->baseUrl}/{$this->setting->phone_number_id}/messages";

        try {
            $response = Http::withToken($this->setting->access_token)
                ->post($url, [
                    'messaging_product' => 'whatsapp',
                    'to' => $to,
                    'type' => 'text',
                    'text' => [
                        'body' => $message
                    ]
                ]);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error("WhatsApp Exception: " . $e->getMessage());
            return false;
        }
    }
}
