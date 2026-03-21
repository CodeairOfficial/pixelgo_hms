<?php

namespace App\Http\Controllers\Api\Owner\Operations;

use App\Http\Controllers\Controller;
use App\Models\HousekeepingTask;
use App\Models\Owner;
use App\Models\OwnerNotification;
use App\Services\NotificationService;
use App\Constants\RoleConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HousekeepingController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function index(Request $request)
    {
        $user = auth()->user();
        $status = $request->status; // 0: Pending, 1: Completed, etc.

        // If user is Owner/Manager, see all. If Cleaner, see assigned.
        // Assuming role check via parent_id or role name
        $isManager = $user->parent_id == 0; // Simple check, or role based

        $tasks = HousekeepingTask::currentOwner()
            ->when(!$isManager, function ($q) use ($user) {
                $q->where('assigned_staff_id', $user->id);
            })
            ->when($status !== null, function ($q) use ($status) {
                $q->where('status', $status);
            })
            ->with(['room', 'assignedStaff'])
            ->latest()
            ->paginate(getPaginate());

        return responseSuccess('tasks_fetched', ['Tasks fetched successfully'], [
            'tasks' => $tasks
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $task = HousekeepingTask::currentOwner()->find($id);
        if (!$task) {
            return responseError('task_not_found', ['Task not found'], 404);
        }

        $request->validate([
            'status' => 'required|integer|in:0,1,2,3', // 0: Pending, 1: In Progress, 2: Completed, 3: Verified
        ]);

        $oldStatus = $task->status;
        $task->status = $request->status;
        $task->save();

        if ($request->status == 2 && $oldStatus != 2) { // Completed
            // Notify Management
            $this->notificationService->notifyManagement(
                $task->owner_id,
                'Task Completed',
                'Room ' . ($task->room->room_number ?? '') . ' cleaned by ' . (auth()->user()->username)
            );
        }

        return responseSuccess('status_updated', ['Task status updated']);
    }
}
