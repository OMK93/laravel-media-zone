<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Storage Disk
    |--------------------------------------------------------------------------
    |
    | The disk where media files will be stored. This should be configured
    | in your config/filesystems.php file.
    |
    */
    'disk' => env('MEDIA_ZONE_DISK', 'public'),

    /*
    |--------------------------------------------------------------------------
    | Base Storage Path
    |--------------------------------------------------------------------------
    |
    | The base path where media will be stored within the disk.
    |
    */
    'base_path' => env('MEDIA_ZONE_BASE_PATH', 'media'),

    /*
    |--------------------------------------------------------------------------
    | Temporary Upload Path
    |--------------------------------------------------------------------------
    |
    | Files are first uploaded to this temporary directory before being
    | moved to their final destination when associated with a model.
    |
    */
    'temp_path' => env('MEDIA_ZONE_TEMP_PATH', 'media/temp'),

    /*
    |--------------------------------------------------------------------------
    | URL Base
    |--------------------------------------------------------------------------
    |
    | The base URL for serving media files. Leave null to use default.
    |
    */
    'url_base' => env('MEDIA_ZONE_URL_BASE', null),

    /*
    |--------------------------------------------------------------------------
    | Routes Configuration
    |--------------------------------------------------------------------------
    |
    | Configure the package routes. You can disable routes if you want to
    | define your own custom routes.
    |
    */
    'routes' => [
        'enabled' => true,
        'prefix' => 'api/media-zone',
        'middleware' => ['web', 'auth'],
        'name' => 'media-zone.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Global Validation Rules
    |--------------------------------------------------------------------------
    |
    | Default validation rules applied to all uploads unless overridden
    | by model-specific configurations.
    |
    */
    'validation' => [
        'max_file_size' => 10240, // 10MB in KB
        'allowed_mime_types' => [
            'image/jpeg',
            'image/png',
            'image/gif',
            'image/webp',
            'image/svg+xml',
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'video/mp4',
            'video/mpeg',
            'video/quicktime',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Model Configurations
    |--------------------------------------------------------------------------
    |
    | Register your model-specific media zone configurations here.
    | Each model can have custom validation rules per zone.
    |
    | Example:
    | 'models' => [
    |     App\Models\Post::class => App\MediaZone\PostMediaConfig::class,
    |     App\Models\Product::class => App\MediaZone\ProductMediaConfig::class,
    | ],
    |
    */
    'models' => [
        // Register your model configs here
    ],

    /*
    |--------------------------------------------------------------------------
    | Relationship Type
    |--------------------------------------------------------------------------
    |
    | Define the default relationship type for media attachments:
    | - 'one-to-many' (default): Each zone can have one file (or multiple if configured)
    | - 'many-to-many': Media can be shared across multiple models
    |
    */
    'relationship_type' => env('MEDIA_ZONE_RELATIONSHIP', 'one-to-many'),

    /*
    |--------------------------------------------------------------------------
    | Image Processing
    |--------------------------------------------------------------------------
    |
    | Configure automatic image processing capabilities.
    |
    */
    'image_processing' => [
        'enabled' => false,
        'driver' => 'gd', // 'gd' or 'imagick'
        'generate_thumbnails' => false,
        'thumbnail_sizes' => [
            'thumb' => [150, 150],
            'medium' => [300, 300],
            'large' => [800, 800],
        ],
        'optimize' => false,
        'quality' => 90,
    ],

    /*
    |--------------------------------------------------------------------------
    | Auto-delete Files
    |--------------------------------------------------------------------------
    |
    | Automatically delete physical files when Media records are deleted.
    |
    */
    'auto_delete_files' => true,

    /*
    |--------------------------------------------------------------------------
    | Cleanup Temporary Files
    |--------------------------------------------------------------------------
    |
    | Automatically clean up old temporary files that were never associated
    | with a model. Set the number of hours after which temp files expire.
    |
    */
    'cleanup_temp_files' => [
        'enabled' => true,
        'older_than_hours' => 24,
    ],
];