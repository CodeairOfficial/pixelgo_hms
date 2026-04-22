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
     */
    private function getNotificationMessage(): string
    {
        $messages = [
            'report_ready' => "Your {$this->data['report_type']} report is ready for download.",
            'report_failed' => "Failed to generate your {$this->data['report_type']} report. Error: {$this->data['error']}",
            'booking_confirmed' => "Your booking #{$this->data['booking_id']} has been confirmed.",
            'booking_cancelled' => "Your booking #{$this->data['booking_id']} has been cancelled.",
            'payment_received' => "Payment of {$this->data['amount']} for booking #{$this->data['booking_id']} has been received.",
            'payment_failed' => "Payment for booking #{$this->data['booking_id']} has failed. Please update your payment method.",
            'checkin_reminder' => "Reminder: Your check-in is scheduled for {$this->data['checkin_date']}.",
            'checkout_reminder' => "Reminder: Your check-out is scheduled for {$this->data['checkout_date']}.",
            'review_request' => "Please share your experience about your recent stay at {$this->data['hotel_name']}.",
            'system_alert' => "System Alert: {$this->data['message']}",
            'staff_assignment' => "You have been assigned a new task: {$this->data['task_title']}",
            'maintenance_alert' => "Maintenance required for {$this->data['room_number']}: {$this->data['issue']}",
            'inventory_low' => "Inventory alert: {$this->data['item_name']} is running low (current: {$this->data['current']}, minimum: {$this->data['minimum']})",
            'guest_message' => "New message from {$this->data['guest_name']}: {$this->data['message_preview']}",
            'performance_report' => "Your performance report for {$this->data['period']} is now available.",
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
     */
    private function sendPushNotification(object $user, NotificationModel $notification): void
    {
        // Get device tokens for the user
        $deviceTokens = DB::table('user_devices')
            ->where('user_id', $this->userId)
            ->where('user_type', $this->getUserType($user))
            ->whereNotNull('device_token')
            ->pluck('device_token')
            ->toArray();
        
        if (empty($deviceTokens)) {
            return;
        }
        
        // Prepare notification payload
        $payload = [
            'notification' => [
                'title' => $notification->title,
                'body' => $notification->message,
                'sound' => 'default',
                'badge' => 1,
            ],
            'data' => array_merge($this->data, [
                'notification_id' => $notification->id,
                'type' => $this->type,
                'click_action' => $this->data['click_action'] ?? 'FLUTTER_NOTIFICATION_CLICK',
            ]),
        ];
        
        // Send to each device token
        foreach ($deviceTokens as $token) {
            // In a real implementation, you would use Firebase Cloud Messaging or similar
            // This is a placeholder for the actual push notification sending logic
            Log::info("Would send push notification to token: {$token}", $payload);
        }
    }

    /**
     * Send SMS notification.
     */
    private function sendSms(object $user, NotificationModel $notification): void
    {
        if (empty($user->mobile)) {
            return;
        }
        
        $message = "{$notification->title}: {$notification->message}";
        
        // In a real implementation, you would use an SMS gateway
        // This is a placeholder for the actual SMS sending logic
        Log::info("Would send SMS to {$user->mobile}: {$message}");
    }

    /**
     * Send WhatsApp notification.
     */
    private function sendWhatsApp(object $user, NotificationModel $notification): void
    {
        if (empty($user->mobile)) {
            return;
        }
        
        $message = "{$notification->title}\n\n{$notification->message}";
        
        // In a real implementation, you would use WhatsApp Business API
        // This is a placeholder for the actual WhatsApp sending logic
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