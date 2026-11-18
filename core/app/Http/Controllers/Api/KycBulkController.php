<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\BulkKycRequest;
use App\Models\Guest;
use App\Events\KycStatusChanged;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class KycBulkController extends Controller
{
    /**
     * Handle bulk KYC operations
     */
    public function bulk(BulkKycRequest $request): JsonResponse|StreamedResponse
    {
        $action = $request->input('action');
        $ids = $request->input('ids');

        try {
            switch ($action) {
                case 'delete':
                    return $this->bulkDelete($ids);
                case 'update_status':
                    return $this->bulkUpdateStatus($ids, $request->input('status'));
                case 'export':
                    return $this->bulkExport($ids);
                default:
                    return response()->json([
                        'success' => false,
                        'message' => 'Invalid action specified'
                    ], 400);
            }
        } catch (\Exception $e) {
            Log::error('Bulk KYC operation failed', [
                'action' => $action,
                'ids' => $ids,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Bulk operation failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk delete KYC records
     */
    private function bulkDelete(array $ids): JsonResponse
    {
        $deletedCount = 0;
        $errors = [];

        DB::transaction(function () use ($ids, &$deletedCount, &$errors) {
            foreach ($ids as $id) {
                try {
                    $guest = Guest::findOrFail($id);
                    
                    // Delete associated files
                    if ($guest->id_proof_front) {
                        Storage::disk('public')->delete($guest->id_proof_front);
                    }
                    if ($guest->id_proof_back) {
                        Storage::disk('public')->delete($guest->id_proof_back);
                    }

                    // Fire event before deletion
                    event(new KycStatusChanged($guest, 'deleted'));

                    $guest->delete();
                    $deletedCount++;
                } catch (\Exception $e) {
                    $errors[] = "Failed to delete guest {$id}: " . $e->getMessage();
                }
            }
        });

        return response()->json([
            'success' => true,
            'message' => "Successfully deleted {$deletedCount} KYC records",
            'deleted_count' => $deletedCount,
            'errors' => $errors
        ]);
    }

    /**
     * Bulk update KYC status
     */
    private function bulkUpdateStatus(array $ids, string $status): JsonResponse
    {
        $updatedCount = 0;
        $errors = [];

        DB::transaction(function () use ($ids, $status, &$updatedCount, &$errors) {
            foreach ($ids as $id) {
                try {
                    $guest = Guest::findOrFail($id);
                    // Group 10 (K5): $guest->kyc_status is the
                    // document-completeness accessor ('Complete' /
                    // 'Incomplete'), NOT the stored verification enum
                    // — comparing it to the enum always looked
                    // "different", so every bulk run "updated" every
                    // row and fired a status-changed event for nothing.
                    $oldStatus = $guest->kyc_verification_status;

                    if ($oldStatus !== $status) {
                        $guest->kyc_status = $status;
                        $guest->save();

                        // Fire event for status change
                        event(new KycStatusChanged($guest, 'status_updated', $oldStatus, $status));
                        $updatedCount++;
                    }
                } catch (\Exception $e) {
                    $errors[] = "Failed to update guest {$id}: " . $e->getMessage();
                }
            }
        });

        return response()->json([
            'success' => true,
            'message' => "Successfully updated {$updatedCount} KYC records to {$status}",
            'updated_count' => $updatedCount,
            'errors' => $errors
        ]);
    }

    /**
     * Bulk export KYC records
     */
    private function bulkExport(array $ids): StreamedResponse
    {
        $filename = 'kyc_export_' . date('Y-m-d_H-i-s') . '.csv';

        return response()->stream(function () use ($ids) {
            $handle = fopen('php://output', 'w');

            // CSV headers
            fputcsv($handle, [
                'ID',
                'Name',
                'Email',
                'Mobile',
                'Address',
                'ID Type',
                'ID Number',
                'KYC Status',
                'Created At',
                'Updated At'
            ]);

            // Fetch and write data in chunks to handle large datasets
            Guest::whereIn('id', $ids)
                ->chunk(100, function ($guests) use ($handle) {
                    foreach ($guests as $guest) {
                        fputcsv($handle, [
                            $guest->id,
                            $guest->name,
                            $guest->email,
                            $guest->mobile,
                            $guest->address,
                            $guest->id_type,
                            $guest->id_number,
                            $guest->kyc_status,
                            $guest->created_at,
                            $guest->updated_at
                        ]);
                    }
                });

            fclose($handle);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0'
        ]);
    }

    /**
     * Get bulk operation status/progress. Bulk operations in this
     * controller run synchronously inside bulk() and return their
     * counts directly — no operation id is ever issued and no
     * operation is tracked — so any id looked up here is unknown.
     */
    public function status(string $operationId): JsonResponse
    {
        return response()->json([
            'success' => false,
            'operation_id' => $operationId,
            'status' => 'unknown',
            'message' => 'Unknown bulk operation. Bulk KYC operations run synchronously and do not issue operation ids; their result is returned directly by the bulk endpoint.'
        ], 404);
    }
}