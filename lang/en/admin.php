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
];
