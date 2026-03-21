<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\User;
use App\Services\KycWebhookService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class KycController extends Controller
{
    /**
     * Get KYC information for authenticated user
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        try {
            $user = auth('sanctum')->user();
            
            $kycData = [
                'user_id' => $user->id,
                'kyc_data' => $user->kyc_data,
                'kyc_status' => $this->getKycStatus($user),
                'verification_level' => $this->getVerificationLevel($user),
                'submitted_at' => $user->updated_at,
            ];

            return response()->json([
                'success' => true,
                'message' => 'KYC information retrieved successfully',
                'data' => $kycData
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve KYC information',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Submit KYC information
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'document_type' => 'required|string|in:passport,national_id,driving_license,voter_id',
                'document_number' => 'required|string|max:50',
                'first_name' => 'required|string|max:100',
                'last_name' => 'required|string|max:100',
                'date_of_birth' => 'required|date|before:today',
                'address' => 'required|string|max:255',
                'city' => 'required|string|max:100',
                'state' => 'required|string|max:100',
                'postal_code' => 'required|string|max:20',
                'country' => 'required|string|max:100',
                'document_front' => 'required|image|mimes:jpeg,png,jpg|max:5120',
                'document_back' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
                'selfie' => 'nullable|image|mimes:jpeg,png,jpg|max:5120'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $user = auth('sanctum')->user();

            // Handle file uploads
            $documentFrontPath = null;
            $documentBackPath = null;
            $selfiePath = null;

            if ($request->hasFile('document_front')) {
                $documentFrontPath = $this->uploadKycDocument($request->file('document_front'), 'front', $user->id);
            }

            if ($request->hasFile('document_back')) {
                $documentBackPath = $this->uploadKycDocument($request->file('document_back'), 'back', $user->id);
            }

            if ($request->hasFile('selfie')) {
                $selfiePath = $this->uploadKycDocument($request->file('selfie'), 'selfie', $user->id);
            }

            // Prepare KYC data
            $kycData = [
                'document_type' => $request->document_type,
                'document_number' => $request->document_number,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'date_of_birth' => $request->date_of_birth,
                'address' => $request->address,
                'city' => $request->city,
                'state' => $request->state,
                'postal_code' => $request->postal_code,
                'country' => $request->country,
                'document_front' => $documentFrontPath,
                'document_back' => $documentBackPath,
                'selfie' => $selfiePath,
                'status' => 'pending',
                'submitted_at' => now(),
                'verification_level' => 'basic'
            ];

            // Update user KYC data
            $user->update(['kyc_data' => $kycData]);

            // Trigger webhook if configured
            $this->triggerKycWebhook($user, 'submitted');

            return response()->json([
                'success' => true,
                'message' => 'KYC information submitted successfully',
                'data' => [
                    'kyc_status' => 'pending',
                    'verification_level' => 'basic',
                    'submitted_at' => now()
                ]
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to submit KYC information',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update KYC information
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request)
    {
        try {
            $user = auth('sanctum')->user();
            
            if (!$user->kyc_data) {
                return response()->json([
                    'success' => false,
                    'message' => 'No KYC data found. Please submit KYC information first.'
                ], 404);
            }

            $validator = Validator::make($request->all(), [
                'document_type' => 'sometimes|string|in:passport,national_id,driving_license,voter_id',
                'document_number' => 'sometimes|string|max:50',
                'first_name' => 'sometimes|string|max:100',
                'last_name' => 'sometimes|string|max:100',
                'date_of_birth' => 'sometimes|date|before:today',
                'address' => 'sometimes|string|max:255',
                'city' => 'sometimes|string|max:100',
                'state' => 'sometimes|string|max:100',
                'postal_code' => 'sometimes|string|max:20',
                'country' => 'sometimes|string|max:100',
                'document_front' => 'sometimes|image|mimes:jpeg,png,jpg|max:5120',
                'document_back' => 'sometimes|image|mimes:jpeg,png,jpg|max:5120',
                'selfie' => 'sometimes|image|mimes:jpeg,png,jpg|max:5120'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $kycData = $user->kyc_data;

            // Update text fields
            foreach (['document_type', 'document_number', 'first_name', 'last_name', 'date_of_birth', 'address', 'city', 'state', 'postal_code', 'country'] as $field) {
                if ($request->has($field)) {
                    $kycData[$field] = $request->$field;
                }
            }

            // Handle file uploads
            if ($request->hasFile('document_front')) {
                $kycData['document_front'] = $this->uploadKycDocument($request->file('document_front'), 'front', $user->id);
            }

            if ($request->hasFile('document_back')) {
                $kycData['document_back'] = $this->uploadKycDocument($request->file('document_back'), 'back', $user->id);
            }

            if ($request->hasFile('selfie')) {
                $kycData['selfie'] = $this->uploadKycDocument($request->file('selfie'), 'selfie', $user->id);
            }

            $kycData['updated_at'] = now();
            $kycData['status'] = 'pending'; // Reset to pending when updated

            $user->update(['kyc_data' => $kycData]);

            // Trigger webhook
            $this->triggerKycWebhook($user, 'updated');

            return response()->json([
                'success' => true,
                'message' => 'KYC information updated successfully',
                'data' => [
                    'kyc_status' => $kycData['status'],
                    'verification_level' => $kycData['verification_level'] ?? 'basic',
                    'updated_at' => $kycData['updated_at']
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update KYC information',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get KYC status
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function status()
    {
        try {
            $user = auth('sanctum')->user();
            
            $status = [
                'kyc_status' => $this->getKycStatus($user),
                'verification_level' => $this->getVerificationLevel($user),
                'is_verified' => $this->isKycVerified($user),
                'submitted_at' => $user->kyc_data['submitted_at'] ?? null,
                'verified_at' => $user->kyc_data['verified_at'] ?? null,
                'rejection_reason' => $user->kyc_data['rejection_reason'] ?? null
            ];

            return response()->json([
                'success' => true,
                'message' => 'KYC status retrieved successfully',
                'data' => $status
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve KYC status',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete KYC information
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy()
    {
        try {
            $user = auth('sanctum')->user();
            
            if (!$user->kyc_data) {
                return response()->json([
                    'success' => false,
                    'message' => 'No KYC data found'
                ], 404);
            }

            // Delete uploaded files
            $kycData = $user->kyc_data;
            if (isset($kycData['document_front'])) {
                Storage::delete($kycData['document_front']);
            }
            if (isset($kycData['document_back'])) {
                Storage::delete($kycData['document_back']);
            }
            if (isset($kycData['selfie'])) {
                Storage::delete($kycData['selfie']);
            }

            // Clear KYC data
            $user->update(['kyc_data' => null]);

            // Trigger webhook
            $this->triggerKycWebhook($user, 'deleted');

            return response()->json([
                'success' => true,
                'message' => 'KYC information deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete KYC information',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk KYC operations
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function bulk(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'action' => 'required|string|in:approve,reject,pending',
                'user_ids' => 'required|array|min:1',
                'user_ids.*' => 'required|integer|exists:users,id',
                'rejection_reason' => 'required_if:action,reject|string|max:255'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $userIds = $request->user_ids;
            $action = $request->action;
            $rejectionReason = $request->rejection_reason;

            $users = User::whereIn('id', $userIds)->whereNotNull('kyc_data')->get();

            if ($users->count() !== count($userIds)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Some users not found or have no KYC data'
                ], 404);
            }

            $results = [];

            foreach ($users as $user) {
                $kycData = $user->kyc_data;
                $kycData['status'] = $action;
                
                if ($action === 'approve') {
                    $kycData['verified_at'] = now();
                    $kycData['verification_level'] = 'verified';
                    unset($kycData['rejection_reason']);
                } elseif ($action === 'reject') {
                    $kycData['rejection_reason'] = $rejectionReason;
                    $kycData['rejected_at'] = now();
                    unset($kycData['verified_at']);
                } else {
                    unset($kycData['verified_at'], $kycData['rejected_at'], $kycData['rejection_reason']);
                }

                $user->update(['kyc_data' => $kycData]);

                // Trigger webhook for each user
                $this->triggerKycWebhook($user, $action);

                $results[] = [
                    'user_id' => $user->id,
                    'status' => $action,
                    'processed_at' => now()
                ];
            }

            return response()->json([
                'success' => true,
                'message' => "Bulk KYC {$action} operation completed successfully",
                'data' => [
                    'processed_count' => count($results),
                    'results' => $results
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to process bulk KYC operation',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Upload KYC document
     *
     * @param \Illuminate\Http\UploadedFile $file
     * @param string $type
     * @param int $userId
     * @return string
     */
    private function uploadKycDocument($file, $type, $userId)
    {
        $filename = 'kyc_' . $userId . '_' . $type . '_' . time() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('kyc_documents', $filename, 'public');
        return $path;
    }

    /**
     * Get KYC status
     *
     * @param \App\Models\User $user
     * @return string
     */
    private function getKycStatus($user)
    {
        if (!$user->kyc_data) {
            return 'not_submitted';
        }

        return $user->kyc_data['status'] ?? 'pending';
    }

    /**
     * Get verification level
     *
     * @param \App\Models\User $user
     * @return string
     */
    private function getVerificationLevel($user)
    {
        if (!$user->kyc_data) {
            return 'none';
        }

        return $user->kyc_data['verification_level'] ?? 'basic';
    }

    /**
     * Check if KYC is verified
     *
     * @param \App\Models\User $user
     * @return bool
     */
    private function isKycVerified($user)
    {
        return $this->getKycStatus($user) === 'approve';
    }

    /**
     * Test webhook connectivity
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function testWebhook(Request $request)
    {
        try {
            $webhookService = new KycWebhookService();
            $results = $webhookService->testWebhooks();

            return response()->json([
                'success' => true,
                'message' => 'Webhook test completed',
                'data' => $results
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Webhook test failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Retry webhook for specific user
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\User $user
     * @return \Illuminate\Http\JsonResponse
     */
    public function retryWebhook(Request $request, User $user)
    {
        $validator = Validator::make($request->all(), [
            'event' => 'required|string|in:submitted,approved,rejected,updated'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $webhookService = new KycWebhookService();
            $success = $webhookService->retryWebhook($user, $request->event);

            return response()->json([
                'success' => $success,
                'message' => $success ? 'Webhook retry successful' : 'Webhook retry failed',
                'data' => [
                    'user_id' => $user->id,
                    'event' => $request->event,
                    'timestamp' => now()
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Webhook retry failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Trigger KYC webhook
     *
     * @param \App\Models\User $user
     * @param string $event
     * @return void
     */
    private function triggerKycWebhook($user, $event)
    {
        try {
            $webhookService = new KycWebhookService();
            $webhookService->sendWebhook($user, $event);
        } catch (\Exception $e) {
            \Log::error("KYC Webhook failed", [
                'user_id' => $user->id,
                'event' => $event,
                'error' => $e->getMessage(),
                'timestamp' => now()
            ]);
        }
    }
}