<?php

/*
|--------------------------------------------------------------------------
| Pengajuan Limbah
|--------------------------------------------------------------------------
| Daftar pilihan yang dipakai bersama oleh form publik (/pengajuan-limbah)
| dan panel admin Filament (/admin). Ubah di sini, kedua sisi ikut berubah.
*/

return [

    // Email yang menerima notifikasi setiap ada pengajuan baru (pisahkan dengan koma).
    'notify_to' => array_filter(array_map('trim', explode(',', (string) env(
        'PENGAJUAN_NOTIFY_TO',
        env('MAIL_CONTACT_TO', env('MAIL_FROM_ADDRESS', 'admin@dwidamartirta.co.id'))
    )))),

    // Siapa saja yang boleh login ke /admin.
    'admin' => [
        // Semua email dengan domain ini otomatis boleh masuk.
        'email_domain' => env('ADMIN_EMAIL_DOMAIN', 'dwidamartirta.co.id'),
        // Email tambahan di luar domain (pisahkan dengan koma).
        'emails' => array_filter(array_map('trim', explode(',', (string) env('ADMIN_EMAILS', '')))),
    ],

    // Foto limbah disimpan privat (storage/app/private/pengajuan-limbah),
    // hanya bisa dilihat dari panel admin lewat URL bertanda tangan.
    'upload' => [
        'disk'      => 'local',
        'directory' => 'pengajuan-limbah',
        'max_files' => 5,
        'max_kb'    => 5120,
    ],

    'jenis_limbah' => [
        'Oli bekas (used oil)',
        'Sludge oil / slop oil',
        'Oily water',
        'Aki bekas',
        'Copper slag',
        'Spent garnet / blasting sand',
        'PS ball',
        'Majun / contaminated rag',
        'Paint sludge',
        'Ink sludge',
        'Kaleng / drum bekas',
        'Coolant',
        'Scrap logam (besi, aluminium, tembaga)',
        'Kertas / kardus / pallet kayu',
        'Lainnya',
    ],

    'satuan' => [
        'kg'    => 'Kg',
        'ton'   => 'Ton',
        'liter' => 'Liter',
        'm3'    => 'm³',
        'drum'  => 'Drum',
        'ibc'   => 'IBC',
        'karung'=> 'Karung / jumbo bag',
        'pcs'   => 'Pcs / unit',
    ],

    'kemasan' => [
        'drum'       => 'Drum',
        'ibc'        => 'IBC tank',
        'jumbo_bag'  => 'Jumbo bag',
        'karung'     => 'Karung',
        'curah'      => 'Curah (tanpa kemasan)',
        'tangki'     => 'Tangki / bak penampung',
        'lainnya'    => 'Lainnya',
        'belum'      => 'Belum dikemas',
    ],

    'frekuensi' => [
        'sekali'   => 'Sekali angkut',
        'mingguan' => 'Rutin mingguan',
        'bulanan'  => 'Rutin bulanan',
        'on_call'  => 'Sesuai panggilan (on-call)',
    ],
];
