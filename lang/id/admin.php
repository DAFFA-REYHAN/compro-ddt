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
        'grup_website'     => 'Website',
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

    'umum' => [
        'cache_dibersihkan' => 'Perubahan langsung tampil di website.',
    ],

    'kontak' => [
        'navigasi' => 'Kontak Kantor',
        'judul'    => 'Kontak Kantor',
        'subjudul' => 'Alamat, telepon, email, dan WhatsApp yang tampil di footer, halaman kontak, dan hasil pencarian Google.',
        'tersimpan'=> 'Kontak kantor disimpan',
        'seksi' => [
            'alamat'        => 'Alamat kantor',
            'whatsapp'      => 'WhatsApp',
            'telepon_email' => 'Telepon & email',
            'seo'           => 'Alamat untuk Google (SEO)',
        ],
        'field' => [
            'alamat'        => 'Alamat lengkap',
            'alamat_en'     => 'Alamat (English)',
            'maps_url'      => 'Link Google Maps',
            'telepon'       => 'Telepon kantor',
            'telepon_lain'  => 'Nomor telepon lain',
            'email'         => 'Email',
            'wa_nama'       => 'Nama',
            'wa_keterangan' => 'Keterangan',
            'wa_nomor'      => 'Nomor WhatsApp',
            'wa_pesan'      => 'Pesan pembuka otomatis',
            'jalan'         => 'Jalan',
            'kecamatan'     => 'Kecamatan',
            'kode_pos'      => 'Kode pos',
            'latitude'      => 'Latitude',
            'longitude'     => 'Longitude',
        ],
        'bantuan' => [
            'alamat_en' => 'Dipakai saat website dibuka dalam bahasa Inggris. Kosongkan untuk memakai alamat Indonesia.',
            'whatsapp'  => 'Nomor paling atas jadi WhatsApp utama (tombol CTA, form pengajuan, dan SEO). Seret untuk mengubah urutan.',
            'seo'       => 'Dipakai untuk data terstruktur di Google. Isi sesuai alamat kantor.',
            'koordinat' => 'Untuk peta di beranda & Google. Di Google Maps: klik kanan titik lokasi, lalu klik angka koordinatnya untuk menyalin.',
        ],
        'aksi' => [
            'simpan'       => 'Simpan',
            'tambah_wa'    => 'Tambah WhatsApp',
            'tambah_email' => 'Tambah email',
        ],
    ],

    'pengumuman' => [
        'model'       => 'pengumuman',
        'model_jamak' => 'pengumuman',
        'navigasi'    => 'Pengumuman Popup',
        'sekarang'    => 'Langsung',
        'tanpa_batas' => 'Tanpa batas',
        'seksi' => [
            'kop'       => 'Kop & perihal',
            'isi'       => 'Penerima & pembuka',
            'perubahan' => 'Perubahan (lama → baru)',
            'penutup'   => 'Penutup & tombol',
            'jadwal'    => 'Jadwal tampil',
        ],
        'field' => [
            'label'           => 'Judul surat',
            'nomor_surat'     => 'Nomor surat',
            'tanggal_surat'   => 'Tanggal surat',
            'penerima'        => 'Kepada Yth.',
            'penanda_tangan'  => 'Penanda tangan',
            'badge'           => 'Badge',
            'judul'           => 'Perihal',
            'pembuka'         => 'Paragraf pembuka',
            'perubahan_label' => 'Judul kotak',
            'lama'            => 'Data lama',
            'baru'            => 'Data baru',
            'catatan'         => 'Paragraf penutup',
            'tombol'          => 'Tombol',
            'tombol_label'    => 'Teks tombol',
            'tombol_url'      => 'Link',
            'tombol_ikon'     => 'Ikon',
            'aktif'           => 'Aktif',
            'tampil_mulai'    => 'Tampil mulai',
            'tampil_sampai'   => 'Tampil sampai',
            'status'          => 'Status',
            'diubah'          => 'Terakhir diubah',
        ],
        'bantuan' => [
            'format'        => 'Pakai **teks** untuk huruf tebal. Enter dua kali untuk paragraf baru.',
            'badge'         => 'Ditampilkan sebagai cap di pojok surat. Opsional.',
            'penerima'      => 'Satu baris per baris tujuan.',
            'perubahan'     => 'Opsional. Data lama dicoret, data baru ditandai biru. Cocok untuk info pindah alamat atau ganti nomor.',
            'tombol'        => 'Maksimal 3. Tombol "Saya Mengerti" untuk menutup popup selalu ada.',
            'tampil_mulai'  => 'Kosongkan untuk tampil sekarang.',
            'tampil_sampai' => 'Kosongkan jika tanpa batas.',
            'cara_tampil'   => 'Popup muncul sekali per kunjungan di beranda. Setiap kali pengumuman diedit, popup muncul lagi ke semua pengunjung.',
        ],
        'aksi' => [
            'tambah_perubahan' => 'Tambah kotak perubahan',
            'tambah_tombol'    => 'Tambah tombol',
            'lihat_website'    => 'Lihat di website',
        ],
        'ikon' => [
            'telepon'  => 'Telepon',
            'whatsapp' => 'WhatsApp',
            'peta'     => 'Peta',
            'email'    => 'Email',
            'tautan'   => 'Tautan',
        ],
        'status' => [
            'tayang'    => 'Tayang',
            'terjadwal' => 'Terjadwal',
            'selesai'   => 'Selesai',
            'nonaktif'  => 'Nonaktif',
        ],
    ],

    'galeri' => [
        'model'       => 'foto/video galeri',
        'model_jamak' => 'galeri',
        'navigasi'    => 'Galeri',
        'foto'        => 'Foto',
        'video'       => 'Video',
        'seksi' => [
            'media'      => 'Foto / video',
            'keterangan' => 'Keterangan',
            'tampil'     => 'Tampilan',
        ],
        'field' => [
            'judul'        => 'Judul',
            'judul_en'     => 'Judul (English)',
            'deskripsi'    => 'Deskripsi',
            'deskripsi_en' => 'Deskripsi (English)',
            'lokasi'       => 'Lokasi',
            'lokasi_en'    => 'Lokasi (English)',
            'kategori'     => 'Kategori',
            'tahun'        => 'Tahun',
            'aktif'        => 'Tampil di website',
            'jenis'        => 'Jenis',
        ],
        'kategori' => [
            'pengangkutan' => 'Pengangkutan',
            'bongkar'      => 'Bongkar Muat',
            'penyimpanan'  => 'Penyimpanan & Label',
            'pengiriman'   => 'Pengiriman Akhir',
            'lainnya'      => 'Lainnya',
        ],
        'bantuan' => [
            'file'   => 'JPG, PNG, WEBP, atau video MP4/WEBM. Maksimal 50 MB. Foto besar otomatis diperkecil ke 1920 px.',
            'urutan' => 'Urutan di halaman galeri diatur dari daftar galeri: klik ikon urutkan, lalu seret baris ke atas/bawah.',
        ],
        'aksi' => [
            'lihat'         => 'Lihat',
            'lihat_halaman' => 'Lihat halaman galeri',
            'aktifkan'      => 'Tampilkan',
            'sembunyikan'   => 'Sembunyikan',
        ],
    ],
];
