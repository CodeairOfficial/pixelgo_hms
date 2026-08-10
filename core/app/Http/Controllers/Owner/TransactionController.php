<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\PaymentLog;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        $pageTitle = 'Transactions';
        
        $transactions = PaymentLog::whereHas('booking', function($query) {
            $query->where('owner_id', authOwner()->id);
        })
        ->with('booking')
        ->orderBy('id', 'desc')
        ->paginate(getPaginate());

        return view('owner.transactions.index', compact('pageTitle', 'transactions'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:completed,declined'
        ]);

        $transaction = PaymentLog::whereHas('booking', function($query) {
            $query->where('owner_id', authOwner()->id);
        })->findOrFail($id);

        if ($transaction->status == 'pending' && $request->status == 'completed') {
            $booking = $transaction->booking;
            $booking->paid_amount += $transaction->amount;
            $booking->save();
        }

        $transaction->status = $request->status;
        $transaction->save();

        $notify[] = ['success', 'Transaction status updated successfully.'];
        return back()->withNotify($notify);
    }
}
