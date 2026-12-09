<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Private Storage Disk for Archived Letters & Backups
    |--------------------------------------------------------------------------
    | Defaults to Laravel's private 'local' disk (storage/app/private) so
    | uploaded documents and SQL backups are never exposed directly in public/.
    */
    'storage_disk' => env('ARSIP_STORAGE_DISK', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Maximum Upload Size (Kilobytes)
    |--------------------------------------------------------------------------
    */
    'max_upload_kb' => (int) env('ARSIP_MAX_UPLOAD_KB', 10240),

    /*
    |--------------------------------------------------------------------------
    | Strict Whitelist of Allowed File Extensions & Validated MIME Types
    |--------------------------------------------------------------------------
    */
    'allowed_extensions' => [
        'pdf' => ['application/pdf'],
        'doc' => ['application/msword', 'application/vnd.ms-office', 'application/octet-stream'],
        'docx' => [
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/zip',
        ],
        'xls' => ['application/vnd.ms-excel', 'application/vnd.ms-office', 'application/octet-stream'],
        'xlsx' => [
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'application/zip',
        ],
        'jpg' => ['image/jpeg', 'image/pjpeg'],
        'jpeg' => ['image/jpeg', 'image/pjpeg'],
        'png' => ['image/png'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Extensions Safe for In-Browser Preview
    |--------------------------------------------------------------------------
    */
    'preview_extensions' => ['pdf', 'jpg', 'jpeg', 'png'],

    /*
    |--------------------------------------------------------------------------
    | Login & Action Rate Limiting
    |--------------------------------------------------------------------------
    */
    'max_login_attempts' => (int) env('ARSIP_MAX_LOGIN_ATTEMPTS', 5),
    'login_decay_seconds' => (int) env('ARSIP_LOGIN_DECAY_SECONDS', 60),
];
