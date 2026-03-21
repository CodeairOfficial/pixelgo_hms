<?php

namespace App\Services;

use App\Models\Owner;
use App\Models\OwnerNotification;
use App\Models\Role;
use App\Constants\RoleConstants;

class NotificationService
{
    /**
     * Send notification to a specific owner/staff member
     */
    public function notifyUser($userId, $title, $message, $clickUrl = null)
    {
        try {
            $notif = new OwnerNotification();
            $notif->owner_id = $userId;
            $notif->title = $title;
            $notif->message = $message;
            $notif->click_url = $clickUrl;
            $notif->is_read = 0;
            $notif->save();
            
            // Here you can integrate FCM or other push services
            // $this->sendPushNotification($userId, $title, $message);
            
            return true;
        } catch (\Exception $e) {
            \Log::error('Notification Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Notify all staff with specific roles belonging to an owner (hotel)
     */
    public function notifyByRole($ownerParentId, array $roles, $title, $message)
    {
        $staff = Owner::where('parent_id', $ownerParentId)
            ->whereHas('role', function ($q) use ($roles) {
                $q->whereIn('name', $roles);
            })->get();

        foreach ($staff as $user) {
            $this->notifyUser($user->id, $title, $message);
        }
        
        // Also notify the Owner themselves if they have one of these roles or if it's a management notification?
        // Usually owner wants to know everything or specific things.
        // For now, let's keep it to staff roles + owner if explicitly requested.
    }

    /**
     * Notify Management (Owner + Managers + Receptionists)
     */
    public function notifyManagement($ownerId, $title, $message)
    {
        // Notify the main owner
        $this->notifyUser($ownerId, $title, $message);

        // Notify managers and receptionists
        $this->notifyByRole($ownerId, RoleConstants::getManagementRoles(), $title, $message);
    }
}
