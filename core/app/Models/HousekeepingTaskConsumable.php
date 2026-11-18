<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HousekeepingTaskConsumable extends Model
{
    protected $table = 'hk_task_consumables';
    protected $guarded = ['id'];

    public function task()
    {
        return $this->belongsTo(HousekeepingTask::class, 'housekeeping_task_id');
    }

    public function product()
    {
        return $this->belongsTo(HousekeepingProduct::class, 'product_id');
    }
}
