<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CurrentOwner;

class WhatsAppSetting extends Model
{
    use CurrentOwner;
    protected $table = 'wa_settings';
    protected $guarded = ['id'];

    // Gate item 6 follow-up (2026-11-15): access_token is a WhatsApp
    // Cloud API bearer token. Reads (WhatsAppService Http::withToken)
    // and writes (WhatsAppController) both go through this model, so
    // the cast decrypts/encrypts transparently. Existing rows are
    // re-encrypted by migration 2026_11_15_000001.
    protected $casts = [
        'access_token' => 'encrypted',
    ];
}
