<?php

namespace App\Services;

use App\Models\RazorpayTransfer;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Phase 8 (A5): payout schedule from real settlement data.
 *
 * One payout per ISO week, landing on the Monday after the week ends
 * (weekly default). A week's amount is the sum of the vendor's
 * RazorpayTransfer rows created in that week — the same rows the
 * split builder wrote at checkout, with platform_fee_retained already
 * cut. Nothing here is estimated: a week with no transfers shows 0.
 */
class PayoutScheduleService
{
    public static function forOwner(int $ownerId): array
    {
        $rows = RazorpayTransfer::where('owner_id', $ownerId)
            ->select('id', 'booking_id', 'amount', 'platform_fee_retained', 'status', 'transfer_id', 'processed_at', 'created_at')
            ->orderByDesc('id')
            ->get();

        $weeks = [];
        foreach ($rows as $row) {
            $created = Carbon::parse($row->created_at);
            $weekStart = $created->copy()->startOfWeek(Carbon::MONDAY)->toDateString();
            $weekEnd = $created->copy()->endOfWeek(Carbon::SUNDAY)->toDateString();
            $payoutDate = $created->copy()->endOfWeek(Carbon::SUNDAY)->addDay()->toDateString();
            $weeks[$weekStart] ??= [
                'week_start' => $weekStart,
                'week_end' => $weekEnd,
                'payout_date' => $payoutDate,
                'transfers' => 0,
                'gross' => 0.0,
                'platform_fee' => 0.0,
                'by_status' => [],
            ];
            $weeks[$weekStart]['transfers']++;
            $weeks[$weekStart]['gross'] = round($weeks[$weekStart]['gross'] + (float) $row->amount, 2);
            $weeks[$weekStart]['platform_fee'] = round($weeks[$weekStart]['platform_fee'] + (float) ($row->platform_fee_retained ?? 0), 2);
            $weeks[$weekStart]['by_status'][$row->status] = ($weeks[$weekStart]['by_status'][$row->status] ?? 0) + 1;
        }
        krsort($weeks);

        $today = now()->toDateString();
        $upcoming = array_values(array_filter($weeks, fn ($w) => $w['payout_date'] >= $today));
        $history = array_values(array_filter($weeks, fn ($w) => $w['payout_date'] < $today));
        $nextPayoutDate = Carbon::parse($today)->next(Carbon::MONDAY)->toDateString();
        $upcomingAmount = round(array_sum(array_column($upcoming, 'gross')), 2);

        return [
            'frequency' => 'weekly',
            'payout_day' => 'Monday',
            'next_payout_date' => $nextPayoutDate,
            'upcoming_amount' => $upcomingAmount,
            'upcoming' => $upcoming,
            'history' => $history,
            'totals' => [
                'gross' => round((float) $rows->sum('amount'), 2),
                'platform_fee' => round((float) $rows->sum('platform_fee_retained'), 2),
                'transfers' => $rows->count(),
            ],
        ];
    }
}
