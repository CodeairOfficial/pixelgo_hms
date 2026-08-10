<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class KycController extends Controller
{
    /**
     * Get KYC information for authenticated user
     */
    public function index()
    {
        try {
            $user = auth('sanctum')->user();
            
            $kycData = [
                'user_id' => $user->id,
                'kyc_data' => $user->kyc_data ?? null,
                'kyc_status' => $this->getKycStatus($user),
                'verification_level' => $this->getVerificationLevel($user),
                'submitted_at' => $user->kyc_submitted_at ?? null,
            ];

            $notify[] = 'KYC information retrieved successfully';
            return responseSuccess('kyc_info', $notify, $kycData);

        } catch (\Exception $e) {
            return responseError('failed', 'Failed to retrieve KYC information: ' . $e->getMessage());
        }
    }

    /**
     * Submit KYC information
     */
    public function submit(Request $request)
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
                return responseError('validation_error', $validator->errors());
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

            // Update user KYC data
            $user->kyc_data = [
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
                'document_front_path' => $documentFrontPath,
                'document_back_path' => $documentBackPath,
                'selfie_path' => $selfiePath,
                'submitted_at' => now()->toDateTimeString(),
                'status' => 'pending'
            ];
            
            $user->kyc_submitted_at = now();
            $user->save();

            $notify[] = 'KYC submitted successfully and is under review';
            return responseSuccess('kyc_submitted', $notify, [
                'kyc_data' => $user->kyc_data
            ]);

        } catch (\Exception $e) {
            return responseError('failed', 'Failed to submit KYC: ' . $e->getMessage());
        }
    }

    /**
     * Update KYC information
     */
    public function update(Request $request)
    {
        try {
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
                return responseError('validation_error', $validator->errors());
            }

            $user = auth('sanctum')->user();
            $kycData = $user->kyc_data ?? [];

            // Update fields if provided
            $fields = [
                'document_type', 'document_number', 'first_name', 'last_name',
                'date_of_birth', 'address', 'city', 'state', 'postal_code', 'country'
            ];

            foreach ($fields as $field) {
                if ($request->has($field)) {
                    $kycData[$field] = $request->$field;
                }
            }

            // Handle file uploads
            if ($request->hasFile('document_front')) {
                $kycData['document_front_path'] = $this->uploadKycDocument($request->file('document_front'), 'front', $user->id);
            }

            if ($request->hasFile('document_back')) {
                $kycData['document_back_path'] = $this->uploadKycDocument($request->file('document_back'), 'back', $user->id);
            }

            if ($request->hasFile('selfie')) {
                $kycData['selfie_path'] = $this->uploadKycDocument($request->file('selfie'), 'selfie', $user->id);
            }

            $kycData['updated_at'] = now()->toDateTimeString();
            $kycData['status'] = 'pending'; // Reset status to pending when updating

            $user->kyc_data = $kycData;
            $user->save();

            $notify[] = 'KYC updated successfully';
            return responseSuccess('kyc_updated', $notify, [
                'kyc_data' => $user->kyc_data
            ]);

        } catch (\Exception $e) {
            return responseError('failed', 'Failed to update KYC: ' . $e->getMessage());
        }
    }

    /**
     * Delete KYC information
     */
    public function delete()
    {
        try {
            $user = auth('sanctum')->user();
            
            $user->kyc_data = null;
            $user->kyc_submitted_at = null;
            $user->save();

            $notify[] = 'KYC information deleted successfully';
            return responseSuccess('kyc_deleted', $notify);

        } catch (\Exception $e) {
            return responseError('failed', 'Failed to delete KYC: ' . $e->getMessage());
        }
    }

    /**
     * Get KYC status
     */
    public function status()
    {
        try {
            $user = auth('sanctum')->user();
            
            $status = [
                'has_kyc' => !empty($user->kyc_data),
                'status' => $user->kyc_data['status'] ?? 'not_submitted',
                'submitted_at' => $user->kyc_submitted_at,
                'verification_level' => $this->getVerificationLevel($user)
            ];

            $notify[] = 'KYC status retrieved successfully';
            return responseSuccess('kyc_status', $notify, $status);

        } catch (\Exception $e) {
            return responseError('failed', 'Failed to get KYC status: ' . $e->getMessage());
        }
    }

    /**
     * Upload KYC documents
     */
    public function uploadDocuments(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'document_front' => 'required|image|mimes:jpeg,png,jpg|max:5120',
                'document_back' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
                'selfie' => 'nullable|image|mimes:jpeg,png,jpg|max:5120'
            ]);

            if ($validator->fails()) {
                return responseError('validation_error', $validator->errors());
            }

            $user = auth('sanctum')->user();
            $kycData = $user->kyc_data ?? [];

            // Handle file uploads
            if ($request->hasFile('document_front')) {
                $kycData['document_front_path'] = $this->uploadKycDocument($request->file('document_front'), 'front', $user->id);
            }

            if ($request->hasFile('document_back')) {
                $kycData['document_back_path'] = $this->uploadKycDocument($request->file('document_back'), 'back', $user->id);
            }

            if ($request->hasFile('selfie')) {
                $kycData['selfie_path'] = $this->uploadKycDocument($request->file('selfie'), 'selfie', $user->id);
            }

            $user->kyc_data = $kycData;
            $user->save();

            $notify[] = 'KYC documents uploaded successfully';
            return responseSuccess('documents_uploaded', $notify, [
                'document_paths' => [
                    'front' => $kycData['document_front_path'] ?? null,
                    'back' => $kycData['document_back_path'] ?? null,
                    'selfie' => $kycData['selfie_path'] ?? null
                ]
            ]);

        } catch (\Exception $e) {
            return responseError('failed', 'Failed to upload documents: ' . $e->getMessage());
        }
    }

    /**
     * Helper method to get KYC status
     */
    private function getKycStatus($user)
    {
        if (empty($user->kyc_data)) {
            return 'not_submitted';
        }
        
        return $user->kyc_data['status'] ?? 'pending';
    }

    /**
     * Helper method to get verification level
     */
    private function getVerificationLevel($user)
    {
        if (empty($user->kyc_data)) {
            return 0;
        }
        
        $status = $this->getKycStatus($user);
        
        switch ($status) {
            case 'verified':
                return 3;
            case 'approved':
                return 2;
            case 'pending':
                return 1;
            default:
                return 0;
        }
    }

    /**
     * Helper method to upload KYC document
     */
    private function uploadKycDocument($file, $type, $userId)
    {
        $path = 'kyc/' . $userId;
        $filename = $type . '_' . time() . '.' . $file->getClientOriginalExtension();
        
        $file->storeAs($path, $filename, 'public');
        
        return $path . '/' . $filename;
    }
}