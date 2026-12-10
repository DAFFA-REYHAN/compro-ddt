<?php

/*
|--------------------------------------------------------------------------
| Perusahaan dalam grup (section "Grup Perusahaan" di beranda)
|--------------------------------------------------------------------------
| logo : path di folder public/. Kalau file belum ada, tampil inisial perusahaan.
| bidang_id / bidang_en : keterangan singkat (opsional).
| url : website perusahaan (opsional). Kalau diisi, kartu bisa diklik.
*/

return [
    [
        'nama'      => 'PT Bukit Kabil Raya',
        'logo'      => 'assets/template/img/grup/bukit-kabil-raya.png',
        'bidang_id' => 'Pengelolaan sampah domestik',
        'bidang_en' => 'Domestic waste management',
        'url'       => 'http://bkr.dwidamartirta.co.id/',
    ],
    [
        'nama'      => 'PT Dwidamar Gardapati Investama',
        'logo'      => 'assets/template/img/grup/dwidamar-gardapati-investama.png',
        'bidang_id' => null,
        'bidang_en' => null,
        'url'       => 'https://ddgi.dwidamartirta.co.id',
    ],
    [
        'nama'      => 'PT Dwiguna Veristo',
        'logo'      => 'assets/template/img/grup/dwiguna-veristo.png',
        'bidang_id' => null,
        'bidang_en' => null,
        'url'       => 'https://dgv.dwidamartirta.co.id',
    ],
    [
        'nama'      => 'GA & Partners Lawfirm',
        'logo'      => 'assets/template/img/grup/ga-partners-lawfirm.png',
        'bidang_id' => null,
        'bidang_en' => null,
        'url'       => 'https://gapartnerslawfirm.com/',
    ],
];
