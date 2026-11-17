<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Model;

class OfflineSyncLog extends Model
{
    use CurrentOwner;

    protected $fillable = [
        'owner_id', 'idempotency_key', 'action_type', 'endpoint',
        'payload', 'result', 'server_state',
    ];
}
