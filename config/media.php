<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Media Library Configuration
    |--------------------------------------------------------------------------
    |
    | Konfigurasi untuk Media Library Enterprise
    |
    */

    /*
    |--------------------------------------------------------------------------
    | Default Storage Disk
    |--------------------------------------------------------------------------
    |
    | Disk storage default untuk media assets. Boleh override per-upload.
    |
    */
    'default_disk' => env('MEDIA_STORAGE_DISK', 'media'),

    /*
    |--------------------------------------------------------------------------
    | CDN Configuration
    |--------------------------------------------------------------------------
    |
    | URL CDN untuk serve media assets dengan cepat
    |
    */
    'cdn' => [
        'enabled' => env('MEDIA_CDN_ENABLED', false),
        'url' => env('MEDIA_CDN_URL'),
        'cache_control' => env('MEDIA_CDN_CACHE_CONTROL', 'public, max-age=31536000'),
    ],

    /*
    |--------------------------------------------------------------------------
    | File Upload Limits
    |--------------------------------------------------------------------------
    |
    | Had untuk upload fail
    |
    */
    'upload' => [
        'max_file_size' => env('MEDIA_MAX_FILE_SIZE', 52428800), // 50MB default
        'max_files_per_upload' => env('MEDIA_MAX_FILES_PER_UPLOAD', 20),
        'chunk_size' => env('MEDIA_UPLOAD_CHUNK_SIZE', 1024 * 1024), // 1MB chunks
    ],

    /*
    |--------------------------------------------------------------------------
    | Allowed MIME Types
    |--------------------------------------------------------------------------
    |
    | MIME types yang dibenarkan untuk upload
    |
    */
    'allowed_mimes' => explode(',', env('MEDIA_ALLOWED_MIMES', 
        'image/jpeg,image/png,image/webp,image/avif,image/gif,image/svg+xml,application/pdf'
    )),

    /*
    |--------------------------------------------------------------------------
    | Image Variants Configuration
    |--------------------------------------------------------------------------
    |
    | Konfigurasi untuk automatic image resizing
    |
    */
    'variants' => [
        'enabled' => env('MEDIA_VARIANTS_ENABLED', true),
        
        'sizes' => [
            'thumb' => [
                'width' => 256,
                'height' => null, // Auto calculate
                'quality' => 85,
                'format' => ['jpg', 'webp', 'avif'],
            ],
            'small' => [
                'width' => 640,
                'height' => null,
                'quality' => 85,
                'format' => ['jpg', 'webp', 'avif'],
            ],
            'medium' => [
                'width' => 1280,
                'height' => null,
                'quality' => 80,
                'format' => ['jpg', 'webp', 'avif'],
            ],
            'large' => [
                'width' => 1920,
                'height' => null,
                'quality' => 75,
                'format' => ['jpg', 'webp', 'avif'],
            ],
        ],

        'formats' => [
            'jpg' => ['quality' => 85],
            'webp' => ['quality' => 80],
            'avif' => ['quality' => 70, 'enabled' => env('MEDIA_AVIF_ENABLED', true)],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Queue Configuration
    |--------------------------------------------------------------------------
    |
    | Queue settings untuk media processing jobs
    |
    */
    'queue' => [
        'connection' => env('MEDIA_QUEUE_CONNECTION', 'redis'),
        'media_processing' => env('MEDIA_QUEUE_PROCESSING', 'media'),
        'variants_generation' => env('MEDIA_QUEUE_VARIANTS', 'media-variants'),
        'rebuild_variants' => env('MEDIA_QUEUE_REBUILD', 'media-rebuild'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Security Configuration  
    |--------------------------------------------------------------------------
    |
    | Security settings untuk media handling
    |
    */
    'security' => [
        'virus_scan' => [
            'enabled' => env('MEDIA_VIRUS_SCAN_ENABLED', false),
            'clamav_path' => env('CLAMAV_PATH', '/usr/bin/clamscan'),
            'quarantine_infected' => env('MEDIA_QUARANTINE_INFECTED', true),
        ],

        'signed_urls' => [
            'enabled' => env('MEDIA_SIGNED_URLS_ENABLED', true),
            'expire_minutes' => env('MEDIA_SIGNED_URL_EXPIRE_MINUTES', 15),
        ],

        'rate_limiting' => [
            'upload_attempts' => env('MEDIA_RATE_LIMIT_UPLOADS', 60), // per hour
            'api_requests' => env('MEDIA_RATE_LIMIT_API', 1000), // per hour
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Metadata Configuration
    |--------------------------------------------------------------------------
    |
    | Settings untuk metadata extraction dan processing
    |
    */
    'metadata' => [
        'extract_exif' => env('MEDIA_EXTRACT_EXIF', true),
        'scrub_sensitive_exif' => env('MEDIA_SCRUB_SENSITIVE_EXIF', true),
        'extract_dominant_colors' => env('MEDIA_EXTRACT_COLORS', false),
        'generate_lqip' => env('MEDIA_GENERATE_LQIP', false), // Low Quality Image Placeholders
    ],

    /*
    |--------------------------------------------------------------------------
    | Cleanup Configuration
    |--------------------------------------------------------------------------
    |
    | Automatic cleanup settings
    |
    */
    'cleanup' => [
        'orphaned_files_days' => env('MEDIA_CLEANUP_ORPHANED_DAYS', 90),
        'old_versions_keep' => env('MEDIA_VERSIONS_KEEP', 5),
        'failed_uploads_days' => env('MEDIA_CLEANUP_FAILED_DAYS', 7),
    ],

    /*
    |--------------------------------------------------------------------------
    | UI Configuration
    |--------------------------------------------------------------------------
    |
    | Settings untuk admin interface
    |
    */
    'ui' => [
        'items_per_page' => env('MEDIA_UI_ITEMS_PER_PAGE', 24),
        'preview_variants' => ['thumb', 'small'],
        'admin_columns' => ['thumbnail', 'title', 'type', 'size', 'usage', 'created'],
        'enable_bulk_actions' => env('MEDIA_UI_BULK_ACTIONS', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Integration Settings
    |--------------------------------------------------------------------------
    |
    | Settings untuk integrasi dengan model lain
    |
    */
    'integration' => [
        'default_slots' => [
            'cover' => 'Gambar Utama',
            'gallery' => 'Galeri',
            'thumbnail' => 'Gambar Kecil',
            'hero' => 'Hero Banner',
            'background' => 'Latar Belakang',
            'icon' => 'Ikon',
            'attachment' => 'Lampiran',
        ],

        'auto_alt_text' => env('MEDIA_AUTO_ALT_TEXT', false),
        'require_alt_text' => env('MEDIA_REQUIRE_ALT_TEXT', true),
        'default_focal_point' => ['x' => 50, 'y' => 50], // Center
    ],

    /*
    |--------------------------------------------------------------------------
    | Performance Settings
    |--------------------------------------------------------------------------
    |
    | Settings untuk optimize performance
    |
    */
    'performance' => [
        'lazy_load_variants' => env('MEDIA_LAZY_LOAD_VARIANTS', true),
        'cache_urls' => env('MEDIA_CACHE_URLS', true),
        'cache_ttl' => env('MEDIA_CACHE_TTL', 3600), // 1 hour
        'preload_critical_variants' => ['thumb'],
        'optimize_database_queries' => env('MEDIA_OPTIMIZE_QUERIES', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Logging Configuration
    |--------------------------------------------------------------------------
    |
    | Audit dan logging settings
    |
    */
    'logging' => [
        'enabled' => env('MEDIA_LOGGING_ENABLED', true),
        'log_uploads' => env('MEDIA_LOG_UPLOADS', true),
        'log_deletions' => env('MEDIA_LOG_DELETIONS', true),
        'log_attachments' => env('MEDIA_LOG_ATTACHMENTS', false),
        'log_api_access' => env('MEDIA_LOG_API_ACCESS', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | Backup & Recovery
    |--------------------------------------------------------------------------
    |
    | Settings untuk backup dan recovery
    |
    */
    'backup' => [
        'enabled' => env('MEDIA_BACKUP_ENABLED', false),
        'backup_disk' => env('MEDIA_BACKUP_DISK', 'backup'),
        'backup_original_only' => env('MEDIA_BACKUP_ORIGINAL_ONLY', true),
        'backup_schedule' => env('MEDIA_BACKUP_SCHEDULE', 'daily'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Development Settings
    |--------------------------------------------------------------------------
    |
    | Settings untuk development environment
    |
    */
    'development' => [
        'fake_virus_scan' => env('MEDIA_FAKE_VIRUS_SCAN', true),
        'skip_variants_generation' => env('MEDIA_SKIP_VARIANTS', false),
        'debug_image_processing' => env('MEDIA_DEBUG_PROCESSING', false),
        'mock_external_services' => env('MEDIA_MOCK_EXTERNAL', true),
    ],
];