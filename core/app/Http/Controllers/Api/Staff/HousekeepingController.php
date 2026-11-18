<?php

namespace App\Http\Controllers\Api\Staff;

use App\Http\Controllers\Controller;
use App\Models\HousekeepingTask;
use App\Models\HousekeepingTaskChecklist;
use Illuminate\Http\Request;

class HousekeepingController extends Controller
{
    public function index()
    {
        $tasks = HousekeepingTask::currentOwner()
            ->with('room', 'staff')
            ->where('assigned_staff_id', auth()->id())
            ->orderByDesc('id')
            ->paginate(getPaginate());

        return responseSuccess('success', ['Data fetched successfully'], ['tasks' => $tasks]);
    }

    public function show($id)
    {
        $task = HousekeepingTask::currentOwner()
            ->with('room', 'staff')
            ->where('assigned_staff_id', auth()->id())
            ->findOrFail($id);

        $checklists = HousekeepingTaskChecklist::where('housekeeping_task_id', $task->id)->with('checklistItem')->orderBy('id')->get();

        return responseSuccess('success', ['Data fetched successfully'], [
            'task' => $task,
            'checklists' => $checklists,
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:pending,in_progress,completed']);

        $task = HousekeepingTask::currentOwner()
            ->where('assigned_staff_id', auth()->id())
            ->findOrFail($id);

        $task->status = $request->status;
        // S5: completed_at exists on housekeeping_tasks — stamp it when
        // the task completes (AdminDashboard reads it for staff stats).
        $task->completed_at = $request->status === 'completed' ? now() : null;
        $task->save();

        return responseSuccess('success', ['Status updated successfully'], ['task' => $task]);
    }

    public function toggleChecklistItem($id, $checklistId)
    {
        $task = HousekeepingTask::currentOwner()
            ->where('assigned_staff_id', auth()->id())
            ->findOrFail($id);

        $row = HousekeepingTaskChecklist::where('housekeeping_task_id', $task->id)
            ->where('checklist_item_id', $checklistId)
            ->firstOrFail();

        $row->is_completed = !$row->is_completed;
        $row->save();

        return responseSuccess('success', ['Checklist updated successfully'], ['is_completed' => (int) $row->is_completed]);
    }
}

