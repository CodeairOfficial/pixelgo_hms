<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\NotificationLog;
use App\Models\OwnerLogin;
use App\Models\Transaction;
use App\Models\UserLogin;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function transaction(Request $request, $userId = null)
    {
        

        $remarks = Transaction::distinct('remark')->orderBy('remark')->get('remark');

        $transactions = Transaction::searchable(['trx', 'owner:firstname', 'owner:lastname', 'user:username'])->filter(['trx_type', 'remark'])->dateFilter()->orderBy('id', 'desc')->with('user', 'owner');

        if ($userId) {
            $transactions = $transactions->where('user_id', $userId);
        }

        $transactions = $transactions->paginate(getPaginate());

        return responseSuccess('success', ['Data fetched successfully'], ['transactions' => $transactions, 'remarks' => $remarks]);
    }

    public function loginHistory(Request $request)
    {
        
        $loginLogs = UserLogin::orderBy('id', 'desc')->searchable(['user:username'])->dateFilter()->with('user')->paginate(getPaginate());
        return responseSuccess('success', ['Data fetched successfully'], ['loginLogs' => $loginLogs]);
    }

    public function loginIpHistory($ip)
    {
        
        $loginLogs = UserLogin::where('user_ip', $ip)->orderBy('id', 'desc')->with('user')->paginate(getPaginate());
        return responseSuccess('success', ['Data fetched successfully'], ['loginLogs' => $loginLogs, 'ip' => $ip]);
    }

    public function notificationHistory(Request $request)
    {
        
        $logs = NotificationLog::orderBy('id', 'desc')->searchable(['user:username'])->dateFilter()->with('user')->paginate(getPaginate());
        return responseSuccess('success', ['Data fetched successfully'], ['logs' => $logs]);
    }

    public function ownerLoginHistory(Request $request)
    {
        
        $loginLogs = OwnerLogin::orderBy('id', 'desc')->searchable(['owner:email'])->dateFilter()->with('owner')->paginate(getPaginate());
        return responseSuccess('success', ['Data fetched successfully'], ['loginLogs' => $loginLogs]);
    }

    public function ownerLoginIpHistory($ip)
    {
        
        $loginLogs = OwnerLogin::where('owner_ip', $ip)->orderBy('id', 'desc')->with('owner')->paginate(getPaginate());
        return responseSuccess('success', ['Data fetched successfully'], ['loginLogs' => $loginLogs, 'ip' => $ip]);
    }

    public function emailDetails($id)
    {
        
        $email = NotificationLog::findOrFail($id);
        return responseSuccess('success', ['Data fetched successfully'], ['email' => $email]);
    }

    public function financial() { return response()->json(['status' => 'success', 'data' => []]); }
    public function booking() { return response()->json(['status' => 'success', 'data' => []]); }
    public function user() { return response()->json(['status' => 'success', 'data' => []]); }
    public function owner() { return response()->json(['status' => 'success', 'data' => []]); }
    public function system() { return response()->json(['status' => 'success', 'data' => []]); }
    public function generate() { return response()->json(['status' => 'success', 'url' => '']); }
    public function download($id) { return response()->json(['status' => 'success', 'download_url' => '']); }

}