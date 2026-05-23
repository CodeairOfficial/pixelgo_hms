<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\DeviceToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class NotificationController extends Controller
{
    /**
     * Get notifications
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        $user = $request->user();
        
        $limit = $request->input('limit', 20);
        $page = $request->input('page', 1);
        
        $notifications = Notification::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate($limit, ['*'], 'page', $page);
        
        return response()->json([
            'success' => true,
            'message' => 'Notifications retrieved successfully',
            'data' => [
                'notifications' => $notifications->items(),
                'unread_count' => Notification::where('user_id', $user->id)
                    ->where('is_read', 0)
                    ->count(),
                'pagination' => [
                    'total' => $notifications->total(),
                    'per_page' => $notifications->perPage(),
                    'current_page' => $notifications->currentPage(),
                    'last_page' => $notifications->lastPage(),
                    'has_more_pages' => $notifications->hasMorePages(),
                ]
            ]
        ]);
    }

    /**
     * Mark notification as read
     *
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function read(Request $request, $id)
    {
        $user = $request->user();
        
        $notification = Notification::where('user_id', $user->id)
            ->where('id', $id)
            ->first();
        
        if (!$notification) {
            return response()->json([
                'success' => false,
                'message' => 'Notification not found'
            ], 404);
        }
        
        $notification->is_read = 1;
        $notification->read_at = now();
        $notification->save();
        
        return response()->json([
            'success' => true,
            'message' => 'Notification marked as read',
            'data' => [
                'notification' => $notification
            ]
        ]);
    }

    /**
     * Mark all notifications as read
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function readAll(Request $request)
    {
        $user = $request->user();
        
        $updated = Notification::where('user_id', $user->id)
            ->where('is_read', 0)
            ->update([
                'is_read' => 1,
                'read_at' => now()
            ]);
        
        return response()->json([
            'success' => true,
            'message' => 'All notifications marked as read',
            'data' => [
                'updated_count' => $updated
            ]
        ]);
    }

    /**
     * Add device token for push notifications
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function addDeviceToken(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'device_token' => 'required|string',
            'device_type' => 'required|in:android,ios,web',
            'device_id' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $request->user();
        
        // Check if device token already exists
        $deviceToken = DeviceToken::where('user_id', $user->id)
            ->where('device_token', $request->device_token)
            ->first();
        
        if (!$deviceToken) {
            $deviceToken = new DeviceToken();
            $deviceToken->user_id = $user->id;
            $deviceToken->device_token = $request->device_token;
            $deviceToken->device_type = $request->device_type;
            $deviceToken->device_id = $request->device_id;
            $deviceToken->save();
        } else {
            // Update existing token
            $deviceToken->device_type = $request->device_type;
            $deviceToken->device_id = $request->device_id;
            $deviceToken->save();
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Device token saved successfully',
            'data' => [
                'device_token' => $deviceToken
            ]
        ]);
    }

    /**
     * Update FCM token (owner-style: single token column keyed on user_id).
     * Use this from the Flutter app's NotificationService — matches the
     * owner endpoint's wire format.
     */
    public function updateFcmToken(Request $request)
    {
        $request->validate(['token' => 'required|string']);
        $user = $request->user();

        DeviceToken::updateOrCreate(
            ['user_id' => $user->id, 'token' => $request->token],
            ['is_app' => 1]
        );

        return response()->json([
            'success' => true,
            'message' => 'FCM token updated successfully',
            'data'    => ['user_id' => $user->id],
        ]);
    }
}