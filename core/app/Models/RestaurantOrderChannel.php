<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantOrderChannel extends Model
{
    protected $guarded = ['id'];

    // Webhook-secret encryption (2026-11-15): the per-channel aggregator
    // signing secret was plaintext varchar(191) at rest, and this table
    // had no model — both readers used DB::table() raw. The
    // `encrypted` cast keeps the value readable through this model only;
    // RestaurantOrderChannelController and AggregatorOrderController now
    // go through it. Existing rows are re-encrypted in place by
    // migration 2026_11_15_000002_encrypt_webhook_secrets_at_rest
    // (column widened to TEXT first: a secret encrypts to a ~256-char
    // payload, which does not fit varchar(191)).
    protected $casts = [
        'webhook_secret' => 'encrypted',
    ];
}
