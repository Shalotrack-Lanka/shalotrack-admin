<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Filesystem Disk
    |--------------------------------------------------------------------------
    |
    | Here you may specify the default filesystem disk that should be used
    | by the framework. The "local" disk, as well as a variety of cloud
    | based disks are available to your application for file storage.
    |
    */

    'default' => env('FILESYSTEM_DISK', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Filesystem Disks
    |--------------------------------------------------------------------------
    |
    | Below you may configure as many filesystem disks as necessary, and you
    | may even configure multiple disks for the same driver. Examples for
    | most supported storage drivers are configured here for reference.
    |
    | Supported drivers: "local", "ftp", "sftp", "s3"
    |
    */

    'disks' => [

        'local' => [
            'driver' => 'local',
            'root' => storage_path('app/private'),
            // Off on purpose: nothing in the app makes signed links to this disk, so the built-in
            // /storage/{path} route (GET and PUT) was only attack surface.
            'serve' => false,
            'throw' => false,
            'report' => false,
        ],

        // Payment documents (bank slips). Never reachable by URL: they are streamed only by
        // CustomerDeviceManagementController::bankSlip() after a role check and an audit entry.
        // Stored paths stay "bank_slips/<file>", so the folder is always the "bank_slips/" prefix.
        //
        // BANK_SLIPS_DRIVER=supabase (production): a PRIVATE Supabase Storage bucket over its S3 API, so slips survive
        // container refreshes and instance replacement. Uses the SUPABASE_STORAGE_* settings (key and secret come
        // from SSM, never from the repo).
        // Anything else (local development, tests): a folder on disk. BANK_SLIPS_ROOT points it at a persistent
        // volume if the server keeps files outside storage/app/private.
        'private_slips' => env('BANK_SLIPS_DRIVER', 'local') === 'supabase'
            ? [
                'driver' => 's3',
                'key' => env('SUPABASE_STORAGE_KEY'),
                'secret' => env('SUPABASE_STORAGE_SECRET'),
                'region' => env('SUPABASE_STORAGE_REGION', 'ap-southeast-1'),
                'bucket' => env('SUPABASE_STORAGE_BUCKET'),
                'endpoint' => env('SUPABASE_STORAGE_ENDPOINT'),
                'use_path_style_endpoint' => true,
                'visibility' => 'private',
                'throw' => false,
                'report' => false,
            ]
            : [
                'driver' => 'local',
                'root' => env('BANK_SLIPS_ROOT', storage_path('app/private')),
                'serve' => false,
                'visibility' => 'private',
                'throw' => false,
                'report' => false,
            ],

        's3' => [
            'driver' => 's3',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION'),
            'bucket' => env('AWS_BUCKET'),
            'url' => env('AWS_URL'),
            'endpoint' => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
            'throw' => false,
            'report' => false,
        ],

        'supabase' => [
            'driver' => 's3',
            'key' => env('SUPABASE_STORAGE_KEY'),
            'secret' => env('SUPABASE_STORAGE_SECRET'),
            'region' => env('SUPABASE_STORAGE_REGION', 'ap-southeast-1'),
            'bucket' => env('SUPABASE_STORAGE_BUCKET'),
            'endpoint' => env('SUPABASE_STORAGE_ENDPOINT'),
            'use_path_style_endpoint' => true,
            'throw' => false,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Symbolic Links
    |--------------------------------------------------------------------------
    |
    | Here you may configure the symbolic links that will be created when the
    | `storage:link` Artisan command is executed. The array keys should be
    | the locations of the links and the values should be their targets.
    |
    */

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],

];
