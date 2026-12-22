<?php

/*
| Hanya menimpa batas upload sementara Livewire (dipakai form upload di admin).
| Pengaturan Livewire lainnya tetap memakai bawaan paket.
| Catatan: upload_max_filesize & post_max_size di PHP hosting juga harus >= batas ini.
*/

return [
    'temporary_file_upload' => [
        'disk' => null,
        'rules' => ['required', 'file', 'max:51200'], // 50 MB (video)
        'directory' => null,
        'middleware' => null,
        'preview_mimes' => [
            'png', 'gif', 'bmp', 'svg', 'wav', 'mp4',
            'mov', 'avi', 'wmv', 'mp3', 'm4a',
            'jpg', 'jpeg', 'mpga', 'webp', 'wma', 'webm',
        ],
        'max_upload_time' => 10,
        'cleanup' => true,
    ],
];
