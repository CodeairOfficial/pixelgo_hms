<?php

namespace App\Services;

class IdentityOcrService
{
    /**
     * Process client-extracted identity payload and format guest profile.
     */
    public function processPayload(array $payload): array
    {
        $name = trim($payload['name'] ?? '');
        $documentType = strtoupper($payload['document_type'] ?? 'AADHAR');
        $idNumber = trim($payload['id_number'] ?? '');
        $dob = $payload['dob'] ?? null;
        $address = trim($payload['address'] ?? '');
        $gender = strtoupper($payload['gender'] ?? 'M');

        return [
            'name' => $name,
            'document_type' => $documentType,
            'id_number' => $idNumber,
            'dob' => $dob,
            'address' => $address,
            'gender' => $gender,
            'is_valid' => !empty($name) && !empty($idNumber),
        ];
    }
}
