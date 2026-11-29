<?php

namespace App\Services;

use App\Models\LedgerEntry;

/**
 * C13 — clean CSV export of the light general ledger to the formats
 * Tally, Xero, MYOB and QuickBooks each expect. These are file exports,
 * not live API syncs: no vendor in this list offers a free live sync
 * that PixelGo can call without a paid partner agreement, so the export
 * is the honest deliverable. Column layouts follow each product's
 * documented CSV import format.
 */
class LedgerExportService
{
    public static function toCsv(iterable $entries, string $format): string
    {
        $rows = [];
        foreach ($entries as $e) {
            $rows[] = $e;
        }

        switch (strtolower($format)) {
            case 'tally':
                // Tally import: Date, Particulars, Voucher Type, Debit, Credit.
                $headers = ['Date', 'Particulars', 'Voucher Type', 'Debit', 'Credit'];
                $data = array_map(fn (LedgerEntry $e) => [
                    $e->entry_date->format('d-m-Y'),
                    ($e->account?->name ?? $e->category) . ' — ' . ($e->description ?? ''),
                    $e->entry_type === 'expense' ? 'Payment' : 'Receipt',
                    $e->entry_type === 'expense' ? number_format($e->amount, 2, '.', '') : '',
                    $e->entry_type !== 'expense' ? number_format($e->amount, 2, '.', '') : '',
                ], $rows);
                break;
            case 'xero':
                // Xero bank-transaction import.
                $headers = ['Date', 'Amount', 'Payee', 'Description', 'Reference', 'Account Code'];
                $data = array_map(fn (LedgerEntry $e) => [
                    $e->entry_date->format('d/m/Y'),
                    $e->entry_type === 'expense' ? -$e->amount : $e->amount,
                    $e->account?->name ?? $e->category,
                    $e->description ?? '',
                    $e->reference ?? '',
                    $e->account?->code ?? '',
                ], $rows);
                break;
            case 'myob':
                $headers = ['Date', 'Account', 'Description', 'Debit', 'Credit', 'Category', 'Cash Box'];
                $data = array_map(fn (LedgerEntry $e) => [
                    $e->entry_date->format('d/m/Y'),
                    ($e->account?->code ?? '') . ' ' . ($e->account?->name ?? $e->category),
                    $e->description ?? '',
                    $e->entry_type === 'expense' ? number_format($e->amount, 2, '.', '') : '',
                    $e->entry_type !== 'expense' ? number_format($e->amount, 2, '.', '') : '',
                    $e->category ?? '',
                    $e->cash_box_type ?? '',
                ], $rows);
                break;
            case 'quickbooks':
            default:
                // QuickBooks CSV import.
                $headers = ['Date', 'Account', 'Description', 'Amount', 'Category', 'Cash Box Type', 'Reference'];
                $data = array_map(fn (LedgerEntry $e) => [
                    $e->entry_date->format('m/d/Y'),
                    $e->account?->name ?? $e->category,
                    $e->description ?? '',
                    $e->entry_type === 'expense' ? -$e->amount : $e->amount,
                    $e->category ?? '',
                    $e->cash_box_type ?? '',
                    $e->reference ?? '',
                ], $rows);
                break;
        }

        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, $headers);
        foreach ($data as $row) {
            fputcsv($handle, $row);
        }
        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return $csv;
    }
}
