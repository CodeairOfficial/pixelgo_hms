<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CurrentOwner;

class WhatsAppSetting extends Model
{
    use CurrentOwner;
    protected $table = 'wa_settings';
    protected $guarded = ['id'];
}
