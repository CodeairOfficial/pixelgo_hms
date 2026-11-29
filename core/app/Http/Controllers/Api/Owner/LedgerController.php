<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\LedgerAccount;
use App\Models\LedgerEntry;
use App\Services\LedgerExportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * C13 — LIGHT general ledger. Expense categorisation by cash-box type,
 * chart of accounts, trial balance, P&L, plus clean CSV export to
 * Tally / Xero / MYOB / QuickBooks formats. This is a ledger, not a
 * live accounting sync: the marketing claim of a live Tally/QuickBooks
 * API is removed by the defects stream, not here.
 */
class LedgerController extends Controller
{
    public function accounts(Request $request)
    {
        $owner = auth('sanctum')->user();
        LedgerAccount::seedForOwner((int) $owner->id);
        $accounts = LedgerAccount::where('owner_id', $owner->id)->orderBy('code')->get();

        return responseSuccess('chart_of_accounts', ['Chart of accounts fetched'], ['accounts' => $accounts]);
    }

    public function storeAccount(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:20',
            'name' => 'required|string|max:255',
            'account_type' => 'required|string|in:asset,liability,income,expense,equity',
            'cash_box_type' => 'nullable|string|in:cash,bank,upi,card,wallet',
        ]);

        $owner = auth('sanctum')->user();
        $account = LedgerAccount::firstOrCreate(
            ['owner_id' => $owner->id, 'code' => $request->code],
            ['name' => $request->name, 'account_type' => $request->account_type, 'cash_box_type' => $request->cash_box_type]
        );

        return responseSuccess('account_saved', ['Account saved'], ['account' => $account]);
    }

    public function storeEntry(Request $request)
    {
        $request->validate([
            'account_id' => 'required|integer|exists:chart_of_accounts,id',
            'entry_date' => 'required|date',
            'entry_type' => 'required|string|in:expense,income,transfer,adjustment',
            'category' => 'nullable|string|max:80',
            'cash_box_type' => 'nullable|string|in:cash,bank,upi,card,wallet',
            'amount' => 'required|numeric|gt:0',
            'description' => 'nullable|string',
            'reference' => 'nullable|string|max:100',
        ]);

        $owner = auth('sanctum')->user();
        $account = LedgerAccount::where('owner_id', $owner->id)->findOrFail($request->account_id);

        $entry = LedgerEntry::create([
            'owner_id' => $owner->id,
            'account_id' => $account->id,
            'entry_date' => $request->entry_date,
            'entry_type' => $request->entry_type,
            'category' => $request->category ?? $account->name,
            'cash_box_type' => $request->cash_box_type ?? $account->cash_box_type,
            'amount' => $request->amount,
            'description' => $request->description,
            'reference' => $request->reference,
        ]);

        return responseSuccess('entry_saved', ['Ledger entry saved'], ['entry' => $entry->load('account')]);
    }

    public function entries(Request $request)
    {
        $owner = auth('sanctum')->user();
        $entries = LedgerEntry::where('owner_id', $owner->id)
            ->with('account:id,code,name,account_type')
            ->when($request->filled('from'), fn ($q) => $q->whereDate('entry_date', '>=', $request->from))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('entry_date', '<=', $request->to))
            ->when($request->filled('cash_box_type'), fn ($q) => $q->where('cash_box_type', $request->cash_box_type))
            ->when($request->filled('entry_type'), fn ($q) => $q->where('entry_type', $request->entry_type))
            ->orderByDesc('entry_date')
            ->paginate(getPaginate());

        return responseSuccess('ledger_entries', ['Ledger entries fetched'], ['entries' => $entries]);
    }

    /** Trial balance: debits and credits per account for a date range. */
    public function trialBalance(Request $request)
    {
        $owner = auth('sanctum')->user();
        $from = $request->input('from', now()->startOfMonth()->toDateString());
        $to = $request->input('to', now()->toDateString());

        $rows = LedgerEntry::where('owner_id', $owner->id)
            ->whereDate('entry_date', '>=', $from)
            ->whereDate('entry_date', '<=', $to)
            ->with('account:id,code,name,account_type')
            ->get()
            ->groupBy('account_id')
            ->map(function ($entries, $accountId) {
                $account = $entries->first()->account;
                $debit = (float) $entries->where('entry_type', 'expense')->sum('amount');
                $credit = (float) $entries->where('entry_type', '!=', 'expense')->sum('amount');

                return [
                    'account_id' => $accountId,
                    'code' => $account?->code,
                    'name' => $account?->name,
                    'account_type' => $account?->account_type,
                    'debit' => round($debit, 2),
                    'credit' => round($credit, 2),
                    'balance' => round($credit - $debit, 2),
                ];
            })->values();

        return responseSuccess('trial_balance', ['Trial balance fetched'], [
            'from' => $from,
            'to' => $to,
            'rows' => $rows,
            'total_debit' => round((float) $rows->sum('debit'), 2),
            'total_credit' => round((float) $rows->sum('credit'), 2),
        ]);
    }

    /** P&L: income vs expense for a date range, by category. */
    public function profitLoss(Request $request)
    {
        $owner = auth('sanctum')->user();
        $from = $request->input('from', now()->startOfMonth()->toDateString());
        $to = $request->input('to', now()->toDateString());

        $entries = LedgerEntry::where('owner_id', $owner->id)
            ->whereDate('entry_date', '>=', $from)
            ->whereDate('entry_date', '<=', $to)
            ->with('account:id,code,name,account_type')
            ->get();

        $income = $entries->where('entry_type', 'income');
        $expense = $entries->where('entry_type', 'expense');

        $byCategory = function ($set) {
            return $set->groupBy('category')->map(fn ($rows, $cat) => [
                'category' => $cat,
                'total' => round((float) $rows->sum('amount'), 2),
            ])->values();
        };

        $totalIncome = round((float) $income->sum('amount'), 2);
        $totalExpense = round((float) $expense->sum('amount'), 2);

        return responseSuccess('profit_loss', ['P&L fetched'], [
            'from' => $from,
            'to' => $to,
            'income' => ['total' => $totalIncome, 'by_category' => $byCategory($income)],
            'expense' => ['total' => $totalExpense, 'by_category' => $byCategory($expense)],
            'net_profit' => round($totalIncome - $totalExpense, 2),
        ]);
    }

    /** Clean CSV export to Tally / Xero / MYOB / QuickBooks format. */
    public function export(Request $request)
    {
        $request->validate(['format' => 'required|string|in:tally,xero,myob,quickbooks']);
        $owner = auth('sanctum')->user();

        $entries = LedgerEntry::where('owner_id', $owner->id)
            ->with('account:id,code,name')
            ->when($request->filled('from'), fn ($q) => $q->whereDate('entry_date', '>=', $request->from))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('entry_date', '<=', $request->to))
            ->orderBy('entry_date')
            ->get();

        $csv = LedgerExportService::toCsv($entries, $request->format);

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="pixelgo-ledger-' . $request->format . '-' . now()->format('Y-m-d') . '.csv"',
        ]);
    }
}
