<?php

namespace App\Http\Controllers\Admin;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\Reseller;
use App\Models\ResellerTransaction;
use App\Models\ResellerWithdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ManageResellersController extends Controller
{
    public function allResellers()
    {
        $pageTitle = 'All Resellers';
        $resellers = Reseller::orderBy('id', 'desc')->paginate(getPaginate());
        return view('admin.resellers.list', compact('pageTitle', 'resellers'));
    }

    public function activeResellers()
    {
        $pageTitle = 'Active Resellers';
        $resellers = Reseller::where('status', 1)->orderBy('id', 'desc')->paginate(getPaginate());
        return view('admin.resellers.list', compact('pageTitle', 'resellers'));
    }

    public function bannedResellers()
    {
        $pageTitle = 'Banned Resellers';
        $resellers = Reseller::where('status', 0)->orderBy('id', 'desc')->paginate(getPaginate());
        return view('admin.resellers.list', compact('pageTitle', 'resellers'));
    }

    public function detail($id)
    {
        $reseller = Reseller::findOrFail($id);
        $pageTitle = 'Reseller Detail - ' . $reseller->username;
        $totalReferrals = $reseller->referrals()->count();
        $totalCommission = ResellerTransaction::where('reseller_id', $reseller->id)
            ->where('remark', 'commission')
            ->sum(\DB::raw('amount + COALESCE(gst_amount, 0)'));
        $totalWithdrawals = ResellerWithdrawal::where('reseller_id', $reseller->id)->where('status', 1)->sum('amount');
        
        return view('admin.resellers.detail', compact('pageTitle', 'reseller', 'totalReferrals', 'totalCommission', 'totalWithdrawals'));
    }

    public function update(Request $request, $id)
    {
        $reseller = Reseller::findOrFail($id);
        $request->validate([
            'firstname' => 'required|string|max:40',
            'lastname'  => 'required|string|max:40',
            'email'     => 'required|email|string|max:40|unique:resellers,email,' . $reseller->id,
            'mobile'    => 'required|string|max:40|unique:resellers,mobile,' . $reseller->id,
            'status'    => 'required|in:1,0',
        ]);

        $reseller->firstname = $request->firstname;
        $reseller->lastname  = $request->lastname;
        $reseller->email     = $request->email;
        $reseller->mobile    = $request->mobile;
        $reseller->status    = $request->status;
        $reseller->save();

        $notify[] = ['success', 'Reseller detail updated successfully'];
        return back()->withNotify($notify);
    }

    public function addSubBalance(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|gt:0',
            'act'    => 'required|in:add,sub',
            'remark' => 'required|string|max:255',
        ]);

        $reseller = Reseller::findOrFail($id);
        $amount = $request->amount;
        $trx = getTrx();

        $transaction = new ResellerTransaction();
        $transaction->reseller_id = $reseller->id;
        $transaction->amount = $amount;
        $transaction->post_balance = $reseller->balance;
        $transaction->trx = $trx;
        $transaction->details = $request->remark;

        if ($request->act == 'add') {
            $reseller->balance += $amount;
            $transaction->trx_type = '+';
            $notify[] = ['success', gs('cur_symbol') . $amount . ' added successfully'];
        } else {
            if ($amount > $reseller->balance) {
                $notify[] = ['error', $reseller->username . ' has insufficient balance.'];
                return back()->withNotify($notify);
            }
            $reseller->balance -= $amount;
            $transaction->trx_type = '-';
            $notify[] = ['success', gs('cur_symbol') . $amount . ' subtracted successfully'];
        }

        $reseller->save();
        $transaction->post_balance = $reseller->balance;
        $transaction->save();

        return back()->withNotify($notify);
    }

    public function pendingWithdrawals()
    {
        $pageTitle = 'Pending Reseller Withdrawals';
        $withdrawals = ResellerWithdrawal::where('status', 2)->with('reseller')->orderBy('id', 'desc')->paginate(getPaginate());
        return view('admin.resellers.withdrawals', compact('pageTitle', 'withdrawals'));
    }

    public function withdrawalHistory()
    {
        $pageTitle = 'Reseller Withdrawal History';
        $withdrawals = ResellerWithdrawal::where('status', '!=', 2)->with('reseller')->orderBy('id', 'desc')->paginate(getPaginate());
        return view('admin.resellers.withdrawals', compact('pageTitle', 'withdrawals'));
    }

    public function withdrawalDetails($id)
    {
        $withdrawal = ResellerWithdrawal::where('id', $id)->with('reseller')->firstOrFail();
        $pageTitle = $withdrawal->reseller->username . ' Withdrawal Details';
        return view('admin.resellers.withdrawal_details', compact('pageTitle', 'withdrawal'));
    }

    public function approveWithdrawal(Request $request, $id)
    {
        $withdrawal = ResellerWithdrawal::where('id', $id)->where('status', 2)->firstOrFail();
        $withdrawal->status = 1;
        $withdrawal->admin_feedback = $request->details;
        $withdrawal->save();

        $notify[] = ['success', 'Withdrawal approved successfully'];
        return to_route('admin.resellers.withdraw.pending')->withNotify($notify);
    }

    public function rejectWithdrawal(Request $request, $id)
    {
        $request->validate(['details' => 'required']);
        $withdrawal = ResellerWithdrawal::where('id', $id)->where('status', 2)->firstOrFail();
        
        $withdrawal->status = 3;
        $withdrawal->admin_feedback = $request->details;
        $withdrawal->save();

        $reseller = Reseller::findOrFail($withdrawal->reseller_id);
        $reseller->balance += $withdrawal->amount;
        $reseller->save();

        $transaction = new ResellerTransaction();
        $transaction->reseller_id = $reseller->id;
        $transaction->amount = $withdrawal->amount;
        $transaction->post_balance = $reseller->balance;
        $transaction->trx_type = '+';
        $transaction->details = 'Rejected withdrawal Refund';
        $transaction->trx = getTrx();
        $transaction->remark = 'withdrawal_refund';
        $transaction->save();

        $notify[] = ['success', 'Withdrawal rejected successfully'];
        return to_route('admin.resellers.withdraw.pending')->withNotify($notify);
    }

    public function showNotificationSingleForm($id)
    {
        $reseller = \App\Models\Reseller::findOrFail($id);
        $pageTitle = 'Send Notification to ' . $reseller->username;
        return view('admin.resellers.notification_single', compact('pageTitle', 'reseller'));
    }
    public function sendNotificationSingle(\Illuminate\Http\Request $request, $id)
    {
        $request->validate(['message' => 'required', 'subject' => 'required']);
        $reseller = \App\Models\Reseller::findOrFail($id);
        notify($reseller, 'DEFAULT', ['subject' => $request->subject, 'message' => $request->message]);
        $notify[] = ['success', 'Notification sent successfully'];
        return back()->withNotify($notify);
    }
    public function loginHistory($id)
    {
        $reseller = \App\Models\Reseller::findOrFail($id);
        $pageTitle = 'Reseller Login History - ' . $reseller->username;
        // S5: reseller logins are never recorded — user_logins has no
        // reseller_id, there is no ResellerLogin model, and the reseller
        // auth flow writes no login row. Return an empty page rather
        // than querying a column that does not exist.
        $loginLogs = \App\Models\UserLogin::whereRaw('1 = 0')->orderBy('id', 'desc')->with('user')->paginate(getPaginate());
        return view('admin.reports.logins', compact('pageTitle', 'loginLogs'));
    }
    public function loginIpHistory($ip)
    {
        $pageTitle = 'Login by - ' . $ip;
        $loginLogs = \App\Models\UserLogin::where('user_ip', $ip)->orderBy('id', 'desc')->with('user')->paginate(getPaginate());
        return view('admin.reports.logins', compact('pageTitle', 'loginLogs', 'ip'));
    }

    public function login($id)
    {
        Auth::guard('reseller')->loginUsingId($id);
        return to_route('reseller.dashboard');
    }
}