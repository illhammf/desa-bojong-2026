<?php

return [
    // Unggahan sementara tetap di disk lokal walaupun penyimpanan akhirnya S3, sehingga bucket tidak perlu CORS
    // dan OptimasiGambar tetap menerima jalur berkas lokal.
    'temporary_file_upload' => [
        'disk' => 'livewire',
        'rules' => null,
        'directory' => null,
        'middleware' => null,
        'preview_mimes' => [
            'png', 'gif', 'bmp', 'svg', 'wav', 'mp4',
            'mov', 'avi', 'wmv', 'mp3', 'm4a',
            'jpg', 'jpeg', 'mpga', 'webp', 'wma',
        ],
        'max_upload_time' => 5,
        'cleanup' => true,
    ],
];
