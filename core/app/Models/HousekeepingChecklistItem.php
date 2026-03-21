<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CurrentOwner;

class HousekeepingChecklistItem extends Model
{
    use CurrentOwner;
    protected $table = 'hk_checklist_items';
    protected $guarded = ['id'];
}
