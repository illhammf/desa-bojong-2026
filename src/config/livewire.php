<?php

return [
    // Disk 'livewire' lokal saat pengembangan dan memakai bucket privat di Vercel (lihat config/filesystems.php),
    // sehingga foto tetap terbaca walaupun request simpan dilayani container lain.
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
