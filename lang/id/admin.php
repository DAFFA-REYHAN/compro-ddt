<?php

/*
| Teks panel admin (/admin) — Bahasa Indonesia.
| Pasangannya: lang/en/admin.php. Kunci di kedua file harus sama.
*/

return [

    'bahasa' => [
        'label' => 'Bahasa',
        'id'    => 'Indonesia',
        'en'    => 'English',
    ],

    'nav' => [
        'grup_operasional' => 'Operasional',
    ],

    'pengajuan' => [
        'model'        => 'pengajuan limbah',
        'model_jamak'  => 'pengajuan limbah',
        'navigasi'     => 'Pengajuan Limbah',
        'badge_tooltip'=> 'Pengajuan baru belum ditindaklanjuti',

        'seksi' => [
            'pemohon'      => 'Data pemohon',
            'lokasi'       => 'Lokasi & jadwal',
            'limbah'       => 'Daftar limbah',
            'lampiran'     => 'Foto & catatan pemohon',
            'tindak_lanjut'=> 'Tindak lanjut',
            'sistem'       => 'Info sistem',
        ],

        'field' => [
            'kode'               => 'Kode',
            'nama_perusahaan'    => 'Nama perusahaan',
            'perusahaan'         => 'Perusahaan',
            'nama_pic'           => 'Nama PIC',
            'pic'                => 'PIC',
            'jabatan_pic'        => 'Jabatan',
            'telepon'            => 'Telepon / WA',
            'email'              => 'Email',
            'alamat_penjemputan' => 'Alamat penjemputan',
            'kawasan'            => 'Kawasan industri',
            'frekuensi'          => 'Frekuensi',
            'tanggal_diinginkan' => 'Tanggal diinginkan pemohon',
            'jenis_limbah'       => 'Jenis limbah',
            'keterangan'         => 'Keterangan',
            'volume'             => 'Volume',
            'satuan'             => 'Satuan',
            'kemasan'            => 'Kemasan',
            'foto'               => 'Foto',
            'catatan'            => 'Catatan pemohon',
            'status'             => 'Status',
            'jadwal_jemput'      => 'Jadwal penjemputan',
            'ditangani_oleh'     => 'Ditangani oleh',
            'sumber'             => 'Sumber',
            'catatan_internal'   => 'Catatan internal',
            'tambah_catatan'     => 'Tambah catatan internal',
            'masuk'              => 'Masuk',
            'diperbarui'         => 'Diperbarui',
            'ip'                 => 'IP',
            'limbah'             => 'Limbah',
            'jadwal'             => 'Jadwal',
            'pic_internal'       => 'PIC internal',
            'dari'               => 'Dari',
            'sampai'             => 'Sampai',
        ],

        'placeholder' => [
            'kode_otomatis'   => 'Dibuat otomatis',
            'belum_jadwal'    => 'Belum dijadwalkan',
            'tanpa_foto'      => 'Tidak ada foto',
        ],

        'hint' => [
            'catatan_internal' => 'Tidak terlihat oleh pemohon.',
        ],

        'aksi' => [
            'tambah_limbah'  => 'Tambah jenis limbah',
            'catat_manual'   => 'Catat pengajuan manual',
            'ubah_status'    => 'Ubah status',
            'status_diubah'  => 'Status diperbarui',
            'whatsapp'       => 'Chat WhatsApp',
            'pesan_wa'       => 'Halo :nama, kami dari PT Dwi Damar Tirta menindaklanjuti pengajuan limbah :kode.',
        ],

        'filter' => [
            'tanggal_masuk' => 'Tanggal masuk',
        ],

        'tab' => [
            'aktif'       => 'Perlu tindakan',
            'baru'        => 'Baru',
            'dijadwalkan' => 'Dijadwalkan',
            'semua'       => 'Semua',
        ],

        'sumber' => [
            'website' => 'Form website',
            'telepon' => 'Telepon',
            'wa'      => 'WhatsApp',
            'email'   => 'Email',
        ],
    ],

    'status' => [
        'baru'        => 'Baru',
        'dihubungi'   => 'Sudah dihubungi',
        'penawaran'   => 'Penawaran dikirim',
        'dijadwalkan' => 'Penjemputan dijadwalkan',
        'selesai'     => 'Selesai',
        'dibatalkan'  => 'Dibatalkan',
    ],

    'frekuensi' => [
        'sekali'   => 'Sekali angkut',
        'mingguan' => 'Rutin mingguan',
        'bulanan'  => 'Rutin bulanan',
        'on_call'  => 'Sesuai panggilan (on-call)',
    ],

    'satuan' => [
        'kg'     => 'Kg',
        'ton'    => 'Ton',
        'liter'  => 'Liter',
        'm3'     => 'm³',
        'drum'   => 'Drum',
        'ibc'    => 'IBC',
        'karung' => 'Karung / jumbo bag',
        'pcs'    => 'Pcs / unit',
    ],

    'kemasan' => [
        'drum'      => 'Drum',
        'ibc'       => 'IBC tank',
        'jumbo_bag' => 'Jumbo bag',
        'karung'    => 'Karung',
        'curah'     => 'Curah (tanpa kemasan)',
        'tangki'    => 'Tangki / bak penampung',
        'lainnya'   => 'Lainnya',
        'belum'     => 'Belum dikemas',
    ],

    'widget' => [
        'baru'              => 'Pengajuan baru',
        'baru_desc'         => 'Belum dihubungi',
        'aktif'             => 'Perlu ditindaklanjuti',
        'aktif_desc'        => 'Baru, dihubungi, penawaran, dijadwalkan',
        'bulan_ini'         => 'Masuk bulan ini',
        'bulan_lalu'        => 'Bulan lalu: :jumlah',
        'jemput_minggu'     => 'Penjemputan minggu ini',
        'jemput_minggu_desc'=> 'Status dijadwalkan',
    ],
];
