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
            'token' => 'required|string',
            // B4: role + scope the device is registered with, so
            // NotificationService::notifyRoleScope() can address this
            // device by role and outlet instead of blasting the vendor.
            'role' => 'nullable|string|max:100',
            'property_id' => 'nullable|integer',
            'outlet_id' => 'nullable|integer',
        ]);

        $owner = auth()->user();

        $values = ['is_app' => 1];
        if (\Illuminate\Support\Facades\Schema::hasColumn('device_tokens', 'role')) {
            // B4: prefer the client-sent role name; otherwise derive it
            // from the authenticated user (main owner => 'Owner', staff =>
            // their role template name). The server is the authority here.
            $values['role'] = $request->input('role')
                ?: ($owner->parent_id == 0 ? 'Owner' : ($owner->role?->name ?? 'Staff'));
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn('device_tokens', 'property_id')) {
            $values['property_id'] = $request->input('property_id');
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn('device_tokens', 'outlet_id')) {
            $values['outlet_id'] = $request->input('outlet_id');
        }

        \App\Models\DeviceToken::updateOrCreate(
            ['owner_id' => $owner->id, 'token' => $request->token],
            $values
        );

        return responseSuccess('fcm_token_updated', ['FCM token updated successfully']);
    }
}
