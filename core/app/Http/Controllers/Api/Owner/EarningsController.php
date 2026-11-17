<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\CommissionOverride;
use App\Models\RazorpayTransfer;
use App\Services\PayoutScheduleService;
use Illuminate\Http\Request;

/**
 * Phase 8 (A5): marketplace earnings + payout schedule, read from the
 * real settlement rows the split builder wrote at checkout. No money
 * figure here is recomputed: transfer amount and platform_fee_retained
 * come straight from razorpay_transfers, and the withdraw flow the
 * schedule points at is the existing WithdrawController.
 *
 * GET /earnings            — per-booking split rows + totals + effective rate
 * GET /payout-schedule     — weekly (Monday) payout buckets from transfers
 */
class EarningsController extends Controller
{
    /** Channels that count as marketplace for the earnings rows. */
    public const MARKETPLACE_CHANNELS = [
        'pixelgo_marketplace', 'pixelgo_website', 'customer_app',
        'booking_com', 'agoda', 'expedia', 'makemytrip', 'goibibo',
        'airbnb', 'cleartrip', 'yatra',
    ];

    public function index(Request $request)
    {
        $ownerId = getOwnerParentId();

        $transfers = RazorpayTransfer::where('owner_id', $ownerId)
            ->with(['booking:id,booking_number,source_channel,check_in,check_out'])
            ->orderByDesc('id')
            ->paginate(getPaginate());

        $totals = RazorpayTransfer::where('owner_id', $ownerId)
            ->selectRaw('COUNT(*) as transfers, COALESCE(SUM(amount),0) as gross, COALESCE(SUM(platform_fee_retained),0) as platform_fee')
            ->first();

        $override = CommissionOverride::activeFor($ownerId, null);
        $effective = $override
            ? ['type' => $override->commission_type, 'value' => (float) $override->commission_value, 'source' => 'vendor_override', 'outlet_id' => $override->outlet_id]
            : ['type' => gs('platform_commission_type') ?: 'percentage', 'value' => (float) (gs('platform_commission_value') ?? 10), 'source' => 'global'];

        $rows = $transfers->getCollection()->map(function ($t) {
            $booking = $t->booking;
            return [
                'transfer_id' => $t->id,
                'booking_id' => $t->booking_id,
                'booking_number' => $booking?->booking_number,
                'channel' => $booking?->source_channel,
                'check_in' => $booking?->check_in,
                'check_out' => $booking?->check_out,
                'amount' => (float) $t->amount,
                'platform_fee' => (float) ($t->platform_fee_retained ?? 0),
                'status' => $t->status,
                'razorpay_transfer_id' => $t->transfer_id,
                'processed_at' => $t->processed_at,
                'date' => $t->created_at?->toDateString(),
            ];
        });
        $transfers->setCollection($rows);

        return responseSuccess('earnings', ['Earnings fetched'], [
            'earnings' => $transfers,
            'totals' => [
                'transfers' => (int) ($totals->transfers ?? 0),
                'gross' => (float) ($totals->gross ?? 0),
                'platform_fee' => (float) ($totals->platform_fee ?? 0),
            ],
            'effective_commission' => $effective,
        ]);
    }

    public function payoutSchedule()
    {
        $ownerId = getOwnerParentId();

        return responseSuccess('payout_schedule', ['Payout schedule fetched'], [
            'schedule' => PayoutScheduleService::forOwner($ownerId),
            'withdraw_url' => '/withdraw',
        ]);
    }
}
