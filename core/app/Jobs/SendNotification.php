<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\NotificationEmail;
use App\Models\User;
use App\Models\Owner;
use App\Models\Admin;
use App\Models\Notification as NotificationModel;
use Illuminate\Support\Facades\DB;

class SendNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $timeout = 60;
    public $backoff = [10, 30, 60];

    protected $userId;
    protected $type;
    protected $data;
    protected $channel;

    /**
     * Create a new job instance.
     */
    public function __construct(int $userId, string $type, array $data, string $channel = 'all')
    {
        $this->userId = $userId;
        $this->type = $type;
        $this->data = $data;
        $this->channel = $channel;
    }

    /**
     * Group 6: guest-trigger entry point. Dispatches the job but never
     * throws into the caller — a notification failure must not turn a
     * successful payment/cancellation into a 500. Skips silently when
     * there is no user to notify (guest checkout without an account).
     */
    public static function notifyGuest(?int $userId, string $type, array $data, string $channel = 'database'): void
    {
        if (!$userId) {
            return;
        }
        try {
            static::dispatch($userId, $type, $data, $channel);
        } catch (\Throwable $e) {
            Log::warning("Guest notification dispatch failed ({$type} for user {$userId}): " . $e->getMessage());
        }
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            Log::info("Sending notification: {$this->type} to user {$this->userId} via {$this->channel}");
            
            // Determine user type and get user details
            $user = $this->getUser();
            
            if (!$user) {
                Log::warning("User {$this->userId} not found for notification");
                return;
            }
            
            // Store notification in database
            $notification = $this->storeNotification($user);
            
            // Send via selected channels
            $this->sendViaChannels($user, $notification);
            
            // Update notification status
            $notification->update(['status' => 'sent']);
            
            Log::info("Notification sent successfully: {$notification->id}");
            
        } catch (\Exception $e) {
            Log::error("Notification sending failed: " . $e->getMessage());
            
            // Update notification status to failed
            if (isset($notification)) {
                $notification->update([
                    'status' => 'failed',
                    'error' => $e->getMessage(),
                ]);
            }
            
            throw $e;
        }
    }

    /**
     * Get user based on user type in data or context.
     */
    private function getUser(): ?object
    {
        // Check if user type is specified in data
        $userType = $this->data['user_type'] ?? 'user';
        
        switch ($userType) {
            case 'admin':
                return Admin::find($this->userId);
            case 'owner':
                return Owner::find($this->userId);
            case 'user':
            default:
                return User::find($this->userId);
        }
    }

    /**
     * Store notification in database.
     */
    private function storeNotification(object $user): NotificationModel
    {
        $notificationData = [
            'user_id' => $this->userId,
            'user_type' => $this->getUserType($user),
            'type' => $this->type,
            'title' => $this->getNotificationTitle(),
            'message' => $this->getNotificationMessage(),
            'data' => json_encode($this->data),
            'channels' => $this->channel,
            'status' => 'pending',
            'scheduled_for' => $this->data['scheduled_for'] ?? now(),
            'priority' => $this->data['priority'] ?? 'normal',
        ];
        
        return NotificationModel::create($notificationData);
    }

    /**
     * Determine user type from user object.
     */
    private function getUserType(object $user): string
    {
        if ($user instanceof Admin) {
            return 'admin';
        } elseif ($user instanceof Owner) {
            return 'owner';
        } else {
            return 'user';
        }
    }

    /**
     * Get notification title based on type.
     */
    private function getNotificationTitle(): string
    {
        $titles = [
            'report_ready' => 'Your Report is Ready',
            'report_failed' => 'Report Generation Failed',
            'booking_confirmed' => 'Booking Confirmed',
            'booking_cancelled' => 'Booking Cancelled',
            'payment_received' => 'Payment Received',
            'payment_failed' => 'Payment Failed',
            'refund' => 'Refund Initiated',
            'checkin_reminder' => 'Check-in Reminder',
            'checkout_reminder' => 'Check-out Reminder',
            'review_request' => 'Please Review Your Stay',
            'system_alert' => 'System Alert',
            'staff_assignment' => 'New Task Assigned',
            'maintenance_alert' => 'Maintenance Alert',
            'inventory_low' => 'Low Inventory Alert',
            'guest_message' => 'New Message from Guest',
            'performance_report' => 'Performance Report Available',
        ];
        
        return $titles[$this->type] ?? 'Notification';
    }

    /**
     * Get notification message based on type and data.
     *
     * Group 6: the old code built the whole map eagerly, so EVERY
     * dispatch touched keys only its own type carries (report_type,
     * guest_name, ...) — Laravel turns the undefined-index warning into
     * an ErrorException and the job died before storing anything. Every
     * interpolation now falls back, so a dispatch can never fail on a
     * missing optional key.
     */
    private function getNotificationMessage(): string
    {
        $d = $this->data;
        $messages = [
            'report_ready' => "Your " . ($d['report_type'] ?? 'report') . " report is ready for download.",
            'report_failed' => "Failed to generate your " . ($d['report_type'] ?? 'report') . " report. Error: " . ($d['error'] ?? ''),
            'booking_confirmed' => "Your booking #" . ($d['booking_id'] ?? '') . " has been confirmed.",
            'booking_cancelled' => "Your booking #" . ($d['booking_id'] ?? '') . " has been cancelled.",
            'payment_received' => "Payment of " . ($d['amount'] ?? '') . " for booking #" . ($d['booking_id'] ?? '') . " has been received.",
            'payment_failed' => "Payment for booking #" . ($d['booking_id'] ?? '') . " has failed. Please update your payment method.",
            'refund' => "A refund of " . ($d['amount'] ?? '') . " for booking #" . ($d['booking_id'] ?? '') . " has been initiated. Refunds typically take 5 to 7 business days.",
            'checkin_reminder' => "Reminder: Your check-in is scheduled for " . ($d['checkin_date'] ?? '') . ".",
            'checkout_reminder' => "Reminder: Your check-out is scheduled for " . ($d['checkout_date'] ?? '') . ".",
            'review_request' => "Please share your experience about your recent stay at " . ($d['hotel_name'] ?? '') . ".",
            'system_alert' => "System Alert: " . ($d['message'] ?? ''),
            'staff_assignment' => "You have been assigned a new task: " . ($d['task_title'] ?? '') . "",
            'maintenance_alert' => "Maintenance required for " . ($d['room_number'] ?? '') . ": " . ($d['issue'] ?? '') . "",
            'inventory_low' => "Inventory alert: " . ($d['item_name'] ?? '') . " is running low (current: " . ($d['current'] ?? '') . ", minimum: " . ($d['minimum'] ?? '') . ")",
            'guest_message' => "New message from " . ($d['guest_name'] ?? '') . ": " . ($d['message_preview'] ?? '') . "",
            'performance_report' => "Your performance report for " . ($d['period'] ?? '') . " is now available.",
        ];

        return $messages[$this->type] ?? 'You have a new notification.';
    }

    /**
     * Send notification via selected channels.
     */
    private function sendViaChannels(object $user, NotificationModel $notification): void
    {
        $channels = $this->channel === 'all' ? ['database', 'email', 'push'] : [$this->channel];
        
        foreach ($channels as $channel) {
            try {
                switch ($channel) {
                    case 'email':
                        $this->sendEmail($user, $notification);
                        break;
                        
                    case 'push':
                        $this->sendPushNotification($user, $notification);
                        break;
                        
                    case 'sms':
                        $this->sendSms($user, $notification);
                        break;
                        
                    case 'database':
                        // Already stored in database
                        break;
                        
                    case 'whatsapp':
                        $this->sendWhatsApp($user, $notification);
                        break;
                }
                
                Log::info("Notification sent via {$channel} to user {$this->userId}");
                
            } catch (\Exception $e) {
                Log::error("Failed to send notification via {$channel}: " . $e->getMessage());
                
                // Continue with other channels even if one fails
                continue;
            }
        }
    }

    /**
     * Send email notification.
     */
    private function sendEmail(object $user, NotificationModel $notification): void
    {
        if (!filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
            throw new \Exception("Invalid email address: {$user->email}");
        }
        
        $mailData = [
            'user' => $user,
            'notification' => $notification,
            'data' => $this->data,
        ];
        
        Mail::to($user->email)->send(new NotificationEmail($mailData));
    }

    /**
     * Send push notification.
     *
     * Group 6 (FA-055): the old code queried a `user_devices` table that
     * does not exist, then only logged "Would send push". Tokens live in
     * device_tokens (token column, keyed on user_id / owner_id / admin_id
     * by user type); send them through NotificationService, which talks
     * FCM v1 and skips cleanly until the service-account file exists.
     */
    private function sendPushNotification(object $user, NotificationModel $notification): void
    {
        $userType = $this->getUserType($user);
        $column = $userType === 'owner' ? 'owner_id' : ($userType === 'admin' ? 'admin_id' : 'user_id');

        $deviceTokens = \App\Models\DeviceToken::where($column, $this->userId)
            ->whereNotNull('token')
            ->pluck('token')
            ->toArray();

        if (empty($deviceTokens)) {
            return;
        }

        app(\App\Services\NotificationService::class)
            ->sendPushNotificationForTokens($deviceTokens, $notification->title, $notification->message);
    }

    /**
     * Send SMS notification.
     *
     * shortcut: log-only, no SMS gateway is configured for guest
     * notifications; wire a provider here when the user picks one.
     */
    private function sendSms(object $user, NotificationModel $notification): void
    {
        if (empty($user->mobile)) {
            return;
        }

        $message = "{$notification->title}: {$notification->message}";

        Log::info("Would send SMS to {$user->mobile}: {$message}");
    }

    /**
     * Send WhatsApp notification.
     *
     * shortcut: log-only, no WhatsApp provider is configured for guest
     * notifications; wire one here when the user picks one.
     */
    private function sendWhatsApp(object $user, NotificationModel $notification): void
    {
        if (empty($user->mobile)) {
            return;
        }

        $message = "{$notification->title}\n\n{$notification->message}";

        Log::info("Would send WhatsApp to {$user->mobile}: {$message}");
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error("Notification job failed after all retries: " . $exception->getMessage());
        
        // Update notification status to permanently failed
        $notification = NotificationModel::where('user_id', $this->userId)
            ->where('type', $this->type)
            ->latest()
            ->first();
            
        if ($notification) {
            $notification->update([
                'status' => 'permanently_failed',
                'error' => $exception->getMessage(),
            ]);
        }
    }
}