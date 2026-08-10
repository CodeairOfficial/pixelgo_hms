<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AlertEmail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Alert data
     */
    public $alertData;

    /**
     * Create a new message instance.
     */
    public function __construct(array $alertData)
    {
        $this->alertData = $alertData;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $severity = $this->alertData['severity'] ?? 'INFO';
        $subject = "[{$severity}] Database Alert - " . config('app.name') . " - " . date('Y-m-d H:i:s');

        return $this->subject($subject)
                    ->view('emails.database_alert')
                    ->with([
                        'alerts' => $this->alertData['alerts'] ?? [],
                        'severity' => $severity,
                        'timestamp' => $this->alertData['timestamp'] ?? now()->format('Y-m-d H:i:s'),
                        'database' => $this->alertData['database'] ?? 'unknown',
                        'environment' => $this->alertData['environment'] ?? config('app.env'),
                        'appName' => config('app.name'),
                    ]);
    }
}