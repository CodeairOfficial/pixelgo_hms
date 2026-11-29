<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Group 6 (FA-039..042, FA-032, FA-055): in-app notifications for guests
// (and, via SendNotification, owners/admins). Read by
// Api\User\NotificationController, Api\User\DashboardController (unread
// count), and written by Jobs\SendNotification.
class Notification extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
        'scheduled_for' => 'datetime',
    ];
}
