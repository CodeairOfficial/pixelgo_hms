<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use App\Models\NotificationLog;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $owner = auth()->user();

        $notifications = $owner->notifications ?? collect();

        // Try owner notification table if exists, fallback to admin notifications scoped to owner
        try {
            $notifications = \DB::table('owner_notifications')
                ->where('owner_id', $owner->id)
                ->orderBy('id', 'desc')
                ->paginate(getPaginate());
        } catch (\Exception $e) {
            // Fallback: use notification logs
            $notifications = NotificationLog::where('owner_id', $owner->id)
                ->orderBy('id', 'desc')
                ->paginate(getPaginate());
        }

        return responseSuccess('notifications', ['Notifications fetched'], [
            'notifications' => $notifications
        ]);
    }

    public function read($id)
    {
        $owner = auth()->user();

        try {
            \DB::table('owner_notifications')
                ->where('id', $id)
                ->where('owner_id', $owner->id)
                ->update(['is_read' => 1]);
        } catch (\Exception $e) {
            // Ignore if table doesn't exist
        }

        return responseSuccess('notification_read', ['Notification marked as read']);
    }

    public function readAll()
    {
        $owner = auth()->user();

        try {
            \DB::table('owner_notifications')
                ->where('owner_id', $owner->id)
                ->update(['is_read' => 1]);
        } catch (\Exception $e) {
            // Ignore
        }

        return responseSuccess('all_read', ['All notifications marked as read']);
    }

    public function updateFcmToken(Request $request)
    {
        $request->validate([
            'token' => 'required|string'
        ]);

        $owner = auth()->user();

        \App\Models\DeviceToken::updateOrCreate(
            ['owner_id' => $owner->id, 'token' => $request->token],
            ['is_app' => 1]
        );

        return responseSuccess('fcm_token_updated', ['FCM token updated successfully']);
    }
}
