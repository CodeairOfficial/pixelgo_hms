<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RazorpayPaymentOrder extends Model
{
    public const STATUS_CREATED        = 'created';
    public const STATUS_PENDING        = 'pending';
    public const STATUS_AUTHORIZED     = 'authorized';
    public const STATUS_CAPTURED       = 'captured';
    public const STATUS_PARTIALLY_PAID = 'partially_paid';
    public const STATUS_FAILED         = 'failed';
    public const STATUS_REFUNDED       = 'refunded';
    public const STATUS_CANCELLED      = 'cancelled';

    protected $fillable = [
        'razorpay_order_id',
        'razorpay_payment_id',
        'payable_type',
        'payable_id',
        'owner_id',
        'user_id',
        'expected_amount',
        'captured_amount',
        'currency',
        'status',
    ];

    protected $casts = [
        'expected_amount' => 'decimal:2',
        'captured_amount' => 'decimal:2',
    ];
}
