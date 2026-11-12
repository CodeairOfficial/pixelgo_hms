<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeviceToken extends Model
{
    // Group 6: updateOrCreate is the only write path (updateFcmToken,
    // addDeviceToken, all roles) — the base $guarded=['*'] made every
    // call throw MassAssignmentException.
    protected $guarded = [];
}
