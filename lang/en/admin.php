<?php

/*
| Admin panel (/admin) strings — English.
| Counterpart: lang/id/admin.php. Both files must have the same keys.
*/

return [

    'bahasa' => [
        'label' => 'Language',
        'id'    => 'Indonesia',
        'en'    => 'English',
    ],

    'nav' => [
        'grup_operasional' => 'Operations',
        'grup_website'     => 'Website',
    ],

    'pengajuan' => [
        'model'        => 'waste request',
        'model_jamak'  => 'waste requests',
        'navigasi'     => 'Waste Requests',
        'badge_tooltip'=> 'New requests not yet followed up',

        'seksi' => [
            'pemohon'      => 'Requester',
            'lokasi'       => 'Location & schedule',
            'limbah'       => 'Waste items',
            'lampiran'     => 'Photos & requester notes',
            'tindak_lanjut'=> 'Follow-up',
            'sistem'       => 'System info',
        ],

        'field' => [
            'kode'               => 'Code',
            'nama_perusahaan'    => 'Company name',
            'perusahaan'         => 'Company',
            'nama_pic'           => 'Contact person',
            'pic'                => 'Contact',
            'jabatan_pic'        => 'Position',
            'telepon'            => 'Phone / WhatsApp',
            'email'              => 'Email',
            'alamat_penjemputan' => 'Pickup address',
            'kawasan'            => 'Industrial area',
            'frekuensi'          => 'Frequency',
            'tanggal_diinginkan' => 'Requested date',
            'jenis_limbah'       => 'Waste type',
            'keterangan'         => 'Description',
            'volume'             => 'Volume',
            'satuan'             => 'Unit',
            'kemasan'            => 'Packaging',
            'foto'               => 'Photos',
            'catatan'            => 'Requester notes',
            'status'             => 'Status',
            'jadwal_jemput'      => 'Pickup date',
            'ditangani_oleh'     => 'Handled by',
            'sumber'             => 'Source',
            'catatan_internal'   => 'Internal notes',
            'tambah_catatan'     => 'Add internal note',
            'masuk'              => 'Received',
            'diperbarui'         => 'Updated',
            'ip'                 => 'IP',
            'limbah'             => 'Waste',
            'jadwal'             => 'Pickup',
            'pic_internal'       => 'Assigned to',
            'dari'               => 'From',
            'sampai'             => 'Until',
        ],

        'placeholder' => [
            'kode_otomatis'   => 'Generated automatically',
            'belum_jadwal'    => 'Not scheduled yet',
            'tanpa_foto'      => 'No photos',
        ],

        'hint' => [
            'catatan_internal' => 'Not visible to the requester.',
        ],

        'aksi' => [
            'tambah_limbah'  => 'Add waste type',
            'catat_manual'   => 'Record request manually',
            'ubah_status'    => 'Change status',
            'status_diubah'  => 'Status updated',
            'whatsapp'       => 'Chat on WhatsApp',
            // Pesan ke pelanggan tetap berbahasa Indonesia.
            'pesan_wa'       => 'Halo :nama, kami dari PT Dwi Damar Tirta menindaklanjuti pengajuan limbah :kode.',
        ],

        'filter' => [
            'tanggal_masuk' => 'Received date',
        ],

        'tab' => [
            'aktif'       => 'Needs action',
            'baru'        => 'New',
            'dijadwalkan' => 'Scheduled',
            'semua'       => 'All',
        ],

        'sumber' => [
            'website' => 'Website form',
            'telepon' => 'Phone',
            'wa'      => 'WhatsApp',
            'email'   => 'Email',
        ],
    ],

    'status' => [
        'baru'        => 'New',
        'dihubungi'   => 'Contacted',
        'penawaran'   => 'Quotation sent',
        'dijadwalkan' => 'Pickup scheduled',
        'selesai'     => 'Completed',
        'dibatalkan'  => 'Cancelled',
    ],

    'frekuensi' => [
        'sekali'   => 'One-time pickup',
        'mingguan' => 'Weekly',
        'bulanan'  => 'Monthly',
        'on_call'  => 'On call',
    ],

    'satuan' => [
        'kg'     => 'Kg',
        'ton'    => 'Ton',
        'liter'  => 'Litre',
        'm3'     => 'm³',
        'drum'   => 'Drum',
        'ibc'    => 'IBC',
        'karung' => 'Sack / jumbo bag',
        'pcs'    => 'Pcs / unit',
    ],

    'kemasan' => [
        'drum'      => 'Drum',
        'ibc'       => 'IBC tank',
        'jumbo_bag' => 'Jumbo bag',
        'karung'    => 'Sack',
        'curah'     => 'Bulk (unpackaged)',
        'tangki'    => 'Tank / container',
        'lainnya'   => 'Other',
        'belum'     => 'Not packaged yet',
    ],

    'widget' => [
        'baru'              => 'New requests',
        'baru_desc'         => 'Not contacted yet',
        'aktif'             => 'Needs follow-up',
        'aktif_desc'        => 'New, contacted, quoted, scheduled',
        'bulan_ini'         => 'Received this month',
        'bulan_lalu'        => 'Last month: :jumlah',
        'jemput_minggu'     => 'Pickups this week',
        'jemput_minggu_desc'=> 'Scheduled status',
    ],

    'umum' => [
        'cache_dibersihkan' => 'Changes are live on the website.',
    ],

    'kontak' => [
        'navigasi' => 'Office Contact',
        'judul'    => 'Office Contact',
        'subjudul' => 'Address, phone, email, and WhatsApp shown in the footer, contact page, and Google search results.',
        'tersimpan'=> 'Office contact saved',
        'seksi' => [
            'alamat'        => 'Office address',
            'whatsapp'      => 'WhatsApp',
            'telepon_email' => 'Phone & email',
            'seo'           => 'Address for Google (SEO)',
        ],
        'field' => [
            'alamat'        => 'Full address',
            'alamat_en'     => 'Address (English)',
            'maps_url'      => 'Google Maps link',
            'telepon'       => 'Office phone',
            'telepon_lain'  => 'Other phone numbers',
            'email'         => 'Email',
            'wa_nama'       => 'Name',
            'wa_keterangan' => 'Description',
            'wa_nomor'      => 'WhatsApp number',
            'wa_pesan'      => 'Prefilled message',
            'jalan'         => 'Street',
            'kecamatan'     => 'District',
            'kode_pos'      => 'Postal code',
            'latitude'      => 'Latitude',
            'longitude'     => 'Longitude',
        ],
        'bantuan' => [
            'alamat_en' => 'Used when the website is viewed in English. Leave empty to use the Indonesian address.',
            'whatsapp'  => 'The top number is the main WhatsApp (CTA buttons, request form, and SEO). Drag to reorder.',
            'seo'       => 'Used for Google structured data. Match the office address.',
            'koordinat' => 'For the home page map & Google. In Google Maps: right-click the location, then click the coordinates to copy them.',
        ],
        'aksi' => [
            'simpan'       => 'Save',
            'tambah_wa'    => 'Add WhatsApp',
            'tambah_email' => 'Add email',
        ],
    ],

    'pengumuman' => [
        'model'       => 'announcement',
        'model_jamak' => 'announcements',
        'navigasi'    => 'Popup Announcements',
        'sekarang'    => 'Immediately',
        'tanpa_batas' => 'No end date',
        'seksi' => [
            'kop'       => 'Letterhead & subject',
            'isi'       => 'Recipient & opening',
            'perubahan' => 'Changes (old → new)',
            'penutup'   => 'Closing & buttons',
            'jadwal'    => 'Display schedule',
        ],
        'field' => [
            'label'           => 'Letter title',
            'nomor_surat'     => 'Reference number',
            'tanggal_surat'   => 'Letter date',
            'penerima'        => 'To',
            'penanda_tangan'  => 'Signed by',
            'badge'           => 'Badge',
            'judul'           => 'Subject',
            'pembuka'         => 'Opening paragraph',
            'perubahan_label' => 'Box title',
            'lama'            => 'Old value',
            'baru'            => 'New value',
            'catatan'         => 'Closing paragraph',
            'tombol'          => 'Buttons',
            'tombol_label'    => 'Button text',
            'tombol_url'      => 'Link',
            'tombol_ikon'     => 'Icon',
            'aktif'           => 'Active',
            'tampil_mulai'    => 'Show from',
            'tampil_sampai'   => 'Show until',
            'status'          => 'Status',
            'diubah'          => 'Last updated',
        ],
        'bantuan' => [
            'format'        => 'Use **text** for bold. Press Enter twice for a new paragraph.',
            'badge'         => 'Shown as a stamp on the letter. Optional.',
            'penerima'      => 'One line per recipient line.',
            'perubahan'     => 'Optional. Old values are struck through, new values highlighted in blue. Good for address or phone changes.',
            'tombol'        => 'Up to 3. A "Saya Mengerti" (Got it) button to close the popup is always shown.',
            'tampil_mulai'  => 'Leave empty to show now.',
            'tampil_sampai' => 'Leave empty for no end date.',
            'cara_tampil'   => 'The popup appears once per visit on the home page. Every edit makes it show again to all visitors.',
        ],
        'aksi' => [
            'tambah_perubahan' => 'Add change box',
            'tambah_tombol'    => 'Add button',
            'lihat_website'    => 'View on website',
        ],
        'ikon' => [
            'telepon'  => 'Phone',
            'whatsapp' => 'WhatsApp',
            'peta'     => 'Map',
            'email'    => 'Email',
            'tautan'   => 'Link',
        ],
        'status' => [
            'tayang'    => 'Live',
            'terjadwal' => 'Scheduled',
            'selesai'   => 'Ended',
            'nonaktif'  => 'Inactive',
        ],
    ],

    'galeri' => [
        'model'       => 'gallery item',
        'model_jamak' => 'gallery',
        'navigasi'    => 'Gallery',
        'foto'        => 'Photo',
        'video'       => 'Video',
        'seksi' => [
            'media'      => 'Photo / video',
            'keterangan' => 'Details',
            'tampil'     => 'Display',
        ],
        'field' => [
            'judul'        => 'Title',
            'judul_en'     => 'Title (English)',
            'deskripsi'    => 'Description',
            'deskripsi_en' => 'Description (English)',
            'lokasi'       => 'Location',
            'lokasi_en'    => 'Location (English)',
            'kategori'     => 'Category',
            'tahun'        => 'Year',
            'aktif'        => 'Show on website',
            'jenis'        => 'Type',
        ],
        'kategori' => [
            'pengangkutan' => 'Transportation',
            'bongkar'      => 'Loading & Unloading',
            'penyimpanan'  => 'Storage & Labeling',
            'pengiriman'   => 'Final Delivery',
            'lainnya'      => 'Other',
        ],
        'bantuan' => [
            'file'   => 'JPG, PNG, WEBP, or MP4/WEBM video. Max 50 MB. Large photos are resized to 1920 px automatically.',
            'urutan' => 'Set the order from the gallery list: click the reorder icon, then drag rows up/down.',
        ],
        'aksi' => [
            'lihat'         => 'View',
            'lihat_halaman' => 'View gallery page',
            'aktifkan'      => 'Show',
            'sembunyikan'   => 'Hide',
        ],
    ],
];
