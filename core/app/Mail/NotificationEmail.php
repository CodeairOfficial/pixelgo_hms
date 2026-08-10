<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NotificationEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $mailData;

    /**
     * Create a new message instance.
     */
    public function __construct(array $mailData)
    {
        $this->mailData = $mailData;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = $this->mailData['notification']->title ?? 'Notification';
        
        return new Envelope(
            subject: $subject,
            from: config('mail.from.address', 'noreply@hotel-management.com'),
            replyTo: config('mail.reply_to.address', 'support@hotel-management.com'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.notification',
            with: [
                'user' => $this->mailData['user'],
                'notification' => $this->mailData['notification'],
                'data' => $this->mailData['data'],
                'appName' => config('app.name', 'Hotel Management System'),
                'currentYear' => date('Y'),
            ],
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}