<?php

namespace App\Notify;

use App\Lib\CurlRequest;
use Twilio\Rest\Client;

class WhatsappGateway {

    /**
     * the number where the whatsapp will send
     *
     * @var string
     */
    public $to;

    /**
     * the name/number where from the whatsapp will send
     *
     * @var string
     */
    public $from;

    /**
     * the message which will be send
     *
     * @var string
     */
    public $message;

    /**
     * the configuration of whatsapp gateway
     *
     * @var object
     */
    public $config;

    public function twilio()
    {
        $account_sid = $this->config->twilio->account_sid;
        $auth_token = $this->config->twilio->auth_token;
        $twilio_number = $this->config->twilio->from;

        if (strpos($twilio_number, 'whatsapp:') === false) {
            $twilio_number = 'whatsapp:' . $twilio_number;
        }

        $client = new Client($account_sid, $auth_token);
        $client->messages->create(
            'whatsapp:+' . $this->to,
            [
                'from' => $twilio_number,
                'body' => $this->message
            ]
        );
    }

    public function wati()
    {
        $endpoint = $this->config->wati->endpoint;
        $token = $this->config->wati->token;
        
        $url = rtrim($endpoint, '/') . '/api/v1/sendSessionMessage/' . $this->to;
        $headers = [
            'Authorization: Bearer ' . $token,
            'Content-Type: application/json'
        ];
        $body = [
            'messageText' => $this->message
        ];
        
        CurlRequest::curlPostContent($url, json_encode($body), $headers);
    }

    public function aisensy()
    {
        $apiKey = $this->config->aisensy->api_key;
        $campaignName = $this->config->aisensy->campaign_name ?? 'session_message';
        
        $url = 'https://backend.aisensy.com/campaign/t1/api/v2';
        $headers = [
            'Content-Type: application/json'
        ];
        $body = [
            'apiKey' => $apiKey,
            'campaignName' => $campaignName,
            'destination' => $this->to,
            'userName' => 'Guest',
            'source' => 'PixelGo HMS',
            'media' => new \stdClass(),
            'templateParams' => [
                $this->message
            ]
        ];
        
        CurlRequest::curlPostContent($url, json_encode($body), $headers);
    }

    public function custom()
    {
        $credential = $this->config->custom;
        $method = $credential->method;
        $shortCodes = [
            '{{message}}' => $this->message,
            '{{number}}' => $this->to,
        ];
        $body = array_combine($credential->body->name, $credential->body->value);
        foreach ($body as $key => $value) {
            $bodyData = str_replace($value, @$shortCodes[$value] ?? $value, $value);
            $body[$key] = $bodyData;
        }
        $header = array_combine($credential->headers->name, $credential->headers->value);
        if ($method == 'get') {
            $credential->url = $credential->url . '?' . http_build_query($body);
            CurlRequest::curlContent($credential->url, $header);
        } else {
            CurlRequest::curlPostContent($credential->url, $body, $header);
        }
    }
}
