<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * RazorpayX vendor payout (Phase 2b): one row per recipient per
 * confirmed payment. The checkout-time split stays on
 * RazorpayTransfer; this row is the payout-side record (pout_… id
 * space, payout lifecycle). Terminal states (processed, reversed,
 * failed, cancelled) are never moved backwards — see
 * RazorpayXPayoutService::applyRemoteStatus().
 */
class VendorPayout extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public const STATUS_PENDING = 'pending';
    public const STATUS_QUEUED = 'queued';
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_PROCESSED = 'processed';
    public const STATUS_REVERSED = 'reversed';
    public const STATUS_FAILED = 'failed';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_SEND_FAILED = 'send_failed';
    public const STATUS_MANUAL_REVIEW = 'manual_review';

    /** Terminal states: no later event may move the row out of these, except processed → reversed. */
    public const TERMINAL_STATUSES = [
        self::STATUS_PROCESSED,
        self::STATUS_REVERSED,
        self::STATUS_FAILED,
        self::STATUS_CANCELLED,
    ];

    /**
     * Active states: at most one active row may exist per transfer.
     * A failed/reversed row is terminal, so its retry is a NEW row
     * (retry_of) — never a re-POST of the dead row.
     */
    public const ACTIVE_STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_QUEUED,
        self::STATUS_PROCESSING,
        self::STATUS_SEND_FAILED,
        self::STATUS_MANUAL_REVIEW,
    ];

    public function isActive(): bool
    {
        return in_array($this->status, self::ACTIVE_STATUSES, true);
    }

    /** The active payout row for a transfer, if any (trigger/retry idempotency). */
    public static function activeForTransfer(int $transferId): ?self
    {
        return static::where('razorpay_transfer_id', $transferId)
            ->whereIn('status', self::ACTIVE_STATUSES)
            ->latest('id')
            ->first();
    }

    /** The failed row this row retries (null for first-attempt rows). */
    public function retryOf()
    {
        return $this->belongsTo(self::class, 'retry_of');
    }

    public function retries()
    {
        return $this->hasMany(self::class, 'retry_of');
    }

    protected $casts = [
        'status_details' => 'array',
        'processed_at' => 'datetime',
        'failed_at' => 'datetime',
    ];

    /** Idempotency key / Razorpay reference_id for this row: vp_<id>. */
    public function referenceId(): string
    {
        return 'vp_' . $this->id;
    }

    public function isTerminal(): bool
    {
        return in_array($this->status, self::TERMINAL_STATUSES, true);
    }

    /** Admin list badge, same pattern as Deposit::statusBadge. */
    public function statusBadge(): \Illuminate\Database\Eloquent\Casts\Attribute
    {
        return new \Illuminate\Database\Eloquent\Casts\Attribute(function () {
            $class = match ($this->status) {
                self::STATUS_PROCESSED => 'badge--success',
                self::STATUS_FAILED, self::STATUS_REVERSED => 'badge--danger',
                self::STATUS_SEND_FAILED, self::STATUS_MANUAL_REVIEW, self::STATUS_QUEUED => 'badge--warning',
                self::STATUS_PROCESSING => 'badge--info',
                default => 'badge--dark',
            };
            return '<span class="badge ' . $class . '">' . ucfirst(str_replace('_', ' ', $this->status)) . '</span>';
        });
    }

    public function transfer()
    {
        return $this->belongsTo(RazorpayTransfer::class, 'razorpay_transfer_id');
    }

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }
}
