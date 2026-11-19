<?php

namespace App\Notify;

use App\Notify\NotifyProcess;
use App\Notify\Notifiable;

class Push extends NotifyProcess implements Notifiable
{

    /**
     * Device Id of receiver
     *
     * @var array
     */
    public $deviceId;

    public $redirectUrl;

    public $pushImage;


    /**
     * Assign value to properties
     *
     * @return void
     */
    public function __construct()
    {
        $this->statusField = 'push_status';
        $this->body = 'push_body';
        $this->globalTemplate = 'push_template';
        $this->notifyConfig = 'firebase_config';
    }


    public function redirectForApp($getTemplateName)
    {

        $screens = [
            'BOOKINGS' => [
                'BOOKING_REQUEST_APPROVED',
                'BOOKING_REQUEST_CANCELED',
                'BOOKING_CANCELED',
                'BOOKING_CANCELED_BY_DATE',
                'CANCEL_BOOKED_ROOM',
            ],
            'TRANSACTIONS' => [
                'DIRECT_PAYMENT_SUCCESSFUL',
                'PAYMENT_MANUAL_APPROVED',
                'PAYMENT_MANUAL_REQUEST',
                'PAYMENT_MANUAL_REJECT',
                'PLAN_PURCHASED',
                'BILL_PAYMENT_COMPLETED',
                'BILL_PAYMENT_REMINDER',
                'WITHDRAW_APPROVE',
                'WITHDRAW_REJECT',
            ],
        ];

        foreach ($screens as $screen => $array) {
            if (in_array($getTemplateName, $array)) {
                return $screen;
            }
        }

        return 'HOME';
    }


    /**
     * Send notification
     *
     * @return void|bool
     */
    public function send()
    {
        if (!gs('pn')) {
            return false;
        }
        //get message from parent
        $message = $this->getMessage();
        if ($message) {
            try {
                // §34: getFilePath() returns a path relative to public/
                // ('assets/admin'); resolve it against public_path() so
                // the file is found whatever the PHP working directory is
                // (under `php artisan serve` the CWD is the Laravel root,
                // where 'assets/admin/push_config.json' does not exist).
                $credentialsFilePath = public_path(getFilePath('pushConfig') . '/push_config.json');
                $client = new \Google_Client();
                $client->setAuthConfig($credentialsFilePath);
                $client->addScope('https://www.googleapis.com/auth/firebase.messaging');
                $client->fetchAccessTokenWithAssertion();
                $token = $client->getAccessToken();
                $access_token = $token['access_token'];
                // Group 6 (FA-063): the project id comes from the uploaded
                // service-account file itself.
                $serviceAccount = json_decode(file_get_contents($credentialsFilePath), true);
                $projectId = $serviceAccount['project_id'] ?? (gs('firebase_config')->projectId ?? null);
                $headers = [
                    "Authorization: Bearer $access_token",
                    'Content-Type: application/json'
                ];

                $data['notification'] = [
                    'body' => $message,
                    'title' => $this->getTitle(),
                    'image' => asset(getFilePath('push')) . '/' . $this->pushImage,
                ];

                $data['data'] = [
                    'icon' => siteFavicon(),
                    'click_action' => $this->redirectUrl,
                    'app_click_action' => $this->redirectForApp($this->templateName)
                ];
                foreach ($this->toAddress as $toAddress) {
                    $data['token'] = $toAddress;
                    $payloadData['message'] = $data;
                    $payload = json_encode($payloadData);
                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/v1/projects/' . $projectId . '/messages:send');
                    curl_setopt($ch, CURLOPT_POST, true);
                    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
                    curl_exec($ch);
                    curl_close($ch);
                }
                $this->createLog('push');
            } catch (\Exception $e) {
                $this->createErrorLog($e->getMessage());
                session()->flash('firebase_error', $e->getMessage());
            }
        }
    }



    /**
     * Configure some properties
     *
     * @return void
     */
    public function prevConfiguration()
    {
        $this->deviceId = [];
        if ($this->user) {
            if (is_object($this->user) && method_exists($this->user, 'deviceTokens')) {
                $this->deviceId = $this->user->deviceTokens()->pluck('token')->toArray();
            }
            $this->receiverName = $this->user->fullname ?? ($this->user->name ?? '');
        }
        $this->toAddress = $this->deviceId;
    }

    private function getTitle()
    {
        return $this->replaceTemplateShortCode($this->template->push_title ?? gs('push_title'));
    }
}
