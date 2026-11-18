<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HousekeepingTaskChecklist extends Model
{
    protected $table = 'hk_task_checklists';
    protected $guarded = ['id'];

    public function task()
    {
        return $this->belongsTo(HousekeepingTask::class, 'housekeeping_task_id');
    }

    public function checklistItem()
    {
        return $this->belongsTo(HousekeepingChecklistItem::class, 'checklist_item_id');
    }
}
