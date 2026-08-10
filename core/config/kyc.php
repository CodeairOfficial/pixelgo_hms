<?php

return [

    /*
    |--------------------------------------------------------------------------
    | KYC Webhook Configuration
    |--------------------------------------------------------------------------
    |
    | This configuration controls the webhook settings for KYC notifications.
    | You can configure multiple webhook URLs and other webhook-related settings.
    |
    */

    'webhooks' => [
        'enabled' => env('KYC_WEBHOOKS_ENABLED', true),
        
        'urls' => [
            env('KYC_WEBHOOK_URL'),
            env('KYC_WEBHOOK_URL_1'),
            env('KYC_WEBHOOK_URL_2'),
            env('KYC_WEBHOOK_URL_3'),
            env('KYC_WEBHOOK_URL_4'),
            env('KYC_WEBHOOK_URL_5'),
        ],

        'secret' => env('KYC_WEBHOOK_SECRET', env('APP_KEY')),
        
        'timeout' => env('KYC_WEBHOOK_TIMEOUT', 30),
        
        'retry' => [
            'max_attempts' => env('KYC_WEBHOOK_MAX_RETRIES', 3),
            'delay' => env('KYC_WEBHOOK_RETRY_DELAY', 60), // seconds
        ],

        'events' => [
            'submitted' => env('KYC_WEBHOOK_EVENT_SUBMITTED', true),
            'approved' => env('KYC_WEBHOOK_EVENT_APPROVED', true),
            'rejected' => env('KYC_WEBHOOK_EVENT_REJECTED', true),
            'updated' => env('KYC_WEBHOOK_EVENT_UPDATED', true),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | KYC Document Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for KYC document handling, validation, and storage.
    |
    */

    'documents' => [
        'allowed_types' => [
            'passport',
            'national_id',
            'driving_license',
            'utility_bill',
            'bank_statement',
        ],

        'max_file_size' => env('KYC_MAX_FILE_SIZE', 5120), // KB (5MB)
        
        'allowed_extensions' => ['jpg', 'jpeg', 'png', 'pdf'],
        
        'storage_disk' => env('KYC_STORAGE_DISK', 'local'),
        
        'storage_path' => 'kyc-documents',
    ],

    /*
    |--------------------------------------------------------------------------
    | KYC Verification Levels
    |--------------------------------------------------------------------------
    |
    | Different levels of KYC verification and their requirements.
    |
    */

    'verification_levels' => [
        'basic' => [
            'required_documents' => ['national_id'],
            'auto_approve' => env('KYC_AUTO_APPROVE_BASIC', false),
        ],
        
        'standard' => [
            'required_documents' => ['national_id', 'utility_bill'],
            'auto_approve' => env('KYC_AUTO_APPROVE_STANDARD', false),
        ],
        
        'premium' => [
            'required_documents' => ['passport', 'utility_bill', 'bank_statement'],
            'auto_approve' => env('KYC_AUTO_APPROVE_PREMIUM', false),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | KYC Status Configuration
    |--------------------------------------------------------------------------
    |
    | Available KYC statuses and their properties.
    |
    */

    'statuses' => [
        'not_submitted' => [
            'label' => 'Not Submitted',
            'color' => 'gray',
            'can_submit' => true,
        ],
        
        'pending' => [
            'label' => 'Pending Review',
            'color' => 'yellow',
            'can_submit' => false,
        ],
        
        'approved' => [
            'label' => 'Approved',
            'color' => 'green',
            'can_submit' => false,
        ],
        
        'rejected' => [
            'label' => 'Rejected',
            'color' => 'red',
            'can_submit' => true,
        ],
        
        'expired' => [
            'label' => 'Expired',
            'color' => 'orange',
            'can_submit' => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | KYC Bulk Operations
    |--------------------------------------------------------------------------
    |
    | Configuration for bulk KYC operations.
    |
    */

    'bulk_operations' => [
        'max_batch_size' => env('KYC_BULK_MAX_BATCH_SIZE', 100),
        'timeout' => env('KYC_BULK_TIMEOUT', 300), // seconds
        'chunk_size' => env('KYC_BULK_CHUNK_SIZE', 10),
    ],

];