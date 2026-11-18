<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\ExecuteVendorPayout;
use App\Models\Owner;
use App\Models\VendorPayout;
use App\Services\VendorPayoutTrigger;

/**
 * RazorpayX vendor payouts (Phase 4): admin list + manual retry.
 * One list page, one retry action — no extra dashboards. Failed and
 * stuck payouts are counted at the top of the page so nothing sits
 * silently unpaid; the retry button reuses the payouts:retry path
 * (new row + retry_of + fresh key via VendorPayoutTrigger), it does
 * not build a second retry mechanism.
 */
class VendorPayoutController extends Controller
{
    public function index()
    {
        $pageTitle = 'Vendor Payouts';

        $payouts = VendorPayout::with(['owner', 'transfer'])
            ->filter(['status', 'owner_id'])
            ->searchable(['payout_id', 'reference_id', 'payment_id', 'utr', 'owner:firstname,lastname,email'])
            ->dateFilter()
            ->latest('id')
            ->paginate(20);

        // Failed / stuck summary, prominent at the top of the page.
        $attentionCounts = VendorPayout::whereIn('status', [
            VendorPayout::STATUS_FAILED,
            VendorPayout::STATUS_REVERSED,
            VendorPayout::STATUS_SEND_FAILED,
            VendorPayout::STATUS_MANUAL_REVIEW,
        ])->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $attentionTotal = (int) $attentionCounts->sum();
        $stuckCount = VendorPayout::whereIn('status', [VendorPayout::STATUS_QUEUED, VendorPayout::STATUS_PROCESSING])
            ->where('created_at', '<', now()->subHours(24))
            ->count();

        $vendors = Owner::whereIn('id', VendorPayout::distinct()->pluck('owner_id'))
            ->orderBy('firstname')
            ->get();

        return view('admin.payouts.index', compact('pageTitle', 'payouts', 'attentionCounts', 'attentionTotal', 'stuckCount', 'vendors'));
    }

    /** Manual retry from the list: same path as `payouts:retry`. */
    public function retry($id)
    {
        $row = VendorPayout::findOrFail($id);

        try {
            $retry = app(VendorPayoutTrigger::class)->retryFailedPayout($row);
        } catch (\Throwable $e) {
            $notify[] = ['error', $e->getMessage()];
            return back()->withNotify($notify);
        }

        ExecuteVendorPayout::dispatch($retry->id);

        $notify[] = ['success', 'Retry payout #' . $retry->id . ' created and dispatched.'];
        return to_route('admin.payouts.list')->withNotify($notify);
    }
}
