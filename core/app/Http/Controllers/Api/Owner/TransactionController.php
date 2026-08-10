<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
 use App\Models\PaymentLog;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        $owner = auth()->user();
        
        $transactions = PaymentLog::whereHas('booking', function($query) use ($owner) {
            $query->where('owner_id', $owner->id);
        })
        ->with('booking')
        ->orderBy('id', 'desc')
        ->paginate(getPaginate());

        return responseSuccess('transactions_data', ['Transactions fetched successfully'], [
            'transactions' => $transactions
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:completed,declined'
        ]);

        $owner = auth()->user();

        $transaction = PaymentLog::whereHas('booking', function($query) use ($owner) {
            $query->where('owner_id', $owner->id);
        })->findOrFail($id);

        if ($transaction->status == 'pending' && $request->status == 'completed') {
            $booking = $transaction->booking;
            $booking->paid_amount += $transaction->amount;
            $booking->save();
        }

        $transaction->status = $request->status;
        $transaction->save();

        return responseSuccess('transaction_status_updated', ['Transaction status updated successfully.'], [
            'transaction' => $transaction
        ]);
    }
}
