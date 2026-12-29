<?php

// Memakai nama S3_* karena nilai AWS_ACCESS_KEY_ID/AWS_SECRET_ACCESS_KEY tidak sampai ke container di Vercel.
// AWS_* tetap menjadi cadangan untuk lingkungan lain.
$s3 = fn (?string $bucket, ?string $url = null): array => [
    'driver' => 's3',
    'key' => env('S3_ACCESS_KEY_ID') ?: env('AWS_ACCESS_KEY_ID'),
    'secret' => env('S3_SECRET_ACCESS_KEY') ?: env('AWS_SECRET_ACCESS_KEY'),
    'region' => env('AWS_DEFAULT_REGION'),
    'bucket' => $bucket,
    'url' => $url,
    'endpoint' => env('AWS_ENDPOINT'),
    'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
    'throw' => false,
    'report' => true,
];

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

        // Dokumen privat warga (KTP, KK). Di Vercel berkas lokal hilang, jadi driver diganti s3 lewat env.
        'local' => env('PRIVATE_DISK_DRIVER', 'local') === 's3'
            ? $s3(env('AWS_BUCKET_PRIVATE'))
            : [
                'driver' => 'local',
                'root' => storage_path('app/private'),
                'serve' => false,
                'throw' => false,
                'report' => false,
            ],

        'public' => env('PUBLIC_DISK_DRIVER', 'local') === 's3'
            // throw: unggahan yang gagal harus terlihat sebagai galat, bukan tersimpan sebagai jalur gambar yang rusak.
            ? array_merge($s3(env('AWS_BUCKET_PUBLIC'), env('AWS_PUBLIC_URL')), ['visibility' => 'public', 'throw' => true])
            : [
                'driver' => 'local',
                'root' => storage_path('app/public'),
                'url' => env('APP_URL').'/storage',
                'visibility' => 'public',
                'throw' => false,
                'report' => false,
            ],

        // Berkas sementara Livewire/Filament (lihat config/livewire.php). Di Vercel request unggah dan request
        // simpan bisa dilayani container berbeda, jadi berkasnya harus di penyimpanan bersama, bukan disk container.
        // Nama driver sengaja bukan 's3' agar unggahan tetap lewat server: untuk driver 's3' Livewire menyuruh
        // peramban mengunggah langsung ke bucket (butuh CORS). Driver didaftarkan di AppServiceProvider.
        'livewire' => env('PRIVATE_DISK_DRIVER', 'local') === 's3'
            ? array_merge($s3(env('AWS_BUCKET_PRIVATE')), ['driver' => 's3-sementara', 'throw' => true])
            : [
                'driver' => 'local',
                'root' => storage_path('app/private'),
                'serve' => false,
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
