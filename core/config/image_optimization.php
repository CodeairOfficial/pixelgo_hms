<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Image Optimization Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains configuration options for image optimization
    | including quality settings, format preferences, and storage paths.
    |
    */

    /*
    |--------------------------------------------------------------------------
    | Default Quality Settings
    |--------------------------------------------------------------------------
    |
    | These are the default quality settings for different image types.
    | Values should be between 1-100 for JPEG and 1-9 for PNG.
    |
    */
    'quality' => [
        'jpeg' => 85,
        'jpg' => 85,
        'png' => 8,
        'webp' => 85,
    ],

    /*
    |--------------------------------------------------------------------------
    | Maximum File Size (in bytes)
    |--------------------------------------------------------------------------
    |
    | Maximum file size allowed for image optimization.
    | Files larger than this will be resized before optimization.
    |
    */
    'max_file_size' => 5 * 1024 * 1024, // 5MB

    /*
    |--------------------------------------------------------------------------
    | Resize Settings
    |--------------------------------------------------------------------------
    |
    | Default resize settings for images that exceed maximum dimensions.
    |
    */
    'resize' => [
        'max_width' => 1920,
        'max_height' => 1080,
        'maintain_aspect_ratio' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Format Conversion
    |--------------------------------------------------------------------------
    |
    | Enable automatic format conversion to more efficient formats.
    |
    */
    'format_conversion' => [
        'enabled' => true,
        'prefer_webp' => true,
        'fallback_to_original' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Progressive JPEG
    |--------------------------------------------------------------------------
    |
    | Enable progressive JPEG encoding for better loading experience.
    |
    */
    'progressive_jpeg' => true,

    /*
    |--------------------------------------------------------------------------
    | Hotel-Specific Storage Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for hotel-specific file storage paths.
    |
    */
    'hotel_specific_storage' => [
        'enabled' => true,
        'base_path' => 'assets/images',
        'guest_identity_path' => 'guest_identity',
        'room_images_path' => 'room_images',
        'hotel_images_path' => 'hotel_images',
        'cover_photos_path' => 'cover_photos',
    ],

    /*
    |--------------------------------------------------------------------------
    | Batch Processing
    |--------------------------------------------------------------------------
    |
    | Settings for batch image processing operations.
    |
    */
    'batch_processing' => [
        'chunk_size' => 50,
        'memory_limit' => '256M',
        'time_limit' => 300, // 5 minutes
    ],

    /*
    |--------------------------------------------------------------------------
    | Backup Settings
    |--------------------------------------------------------------------------
    |
    | Whether to keep original files as backup during optimization.
    |
    */
    'backup' => [
        'keep_original' => false,
        'backup_path' => 'backups/images',
    ],

    /*
    |--------------------------------------------------------------------------
    | Allowed File Types
    |--------------------------------------------------------------------------
    |
    | File types that are allowed for optimization.
    |
    */
    'allowed_types' => [
        'jpeg', 'jpg', 'png', 'gif', 'webp', 'bmp'
    ],

    /*
    |--------------------------------------------------------------------------
    | Optimization Levels
    |--------------------------------------------------------------------------
    |
    | Different optimization levels for different use cases.
    |
    */
    'optimization_levels' => [
        'low' => [
            'quality' => 95,
            'resize' => false,
            'format_conversion' => false,
        ],
        'medium' => [
            'quality' => 85,
            'resize' => true,
            'format_conversion' => false,
        ],
        'high' => [
            'quality' => 75,
            'resize' => true,
            'format_conversion' => true,
        ],
        'maximum' => [
            'quality' => 60,
            'resize' => true,
            'format_conversion' => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | KYC Specific Settings
    |--------------------------------------------------------------------------
    |
    | Special settings for KYC document images.
    |
    */
    'kyc_settings' => [
        'quality' => 90, // Higher quality for document readability
        'max_width' => 1200,
        'max_height' => 1600,
        'format_conversion' => false, // Keep original format for documents
        'progressive_jpeg' => false,
    ],

    /*
    |--------------------------------------------------------------------------
    | Logging
    |--------------------------------------------------------------------------
    |
    | Enable logging for optimization operations.
    |
    */
    'logging' => [
        'enabled' => true,
        'log_level' => 'info',
        'log_file' => 'image_optimization.log',
    ],
];