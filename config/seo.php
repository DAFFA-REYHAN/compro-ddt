<?php

/*
|--------------------------------------------------------------------------
| SEO & data bisnis
|--------------------------------------------------------------------------
| Dipakai untuk canonical URL, sitemap, Open Graph, dan structured data
| (JSON-LD). base_url sengaja tidak memakai APP_URL supaya canonical selalu
| menunjuk ke domain produksi (www) meskipun situs dibuka lewat laragon.
*/

return [
    'base_url' => rtrim(env('SEO_BASE_URL', 'https://www.dwidamartirta.co.id'), '/'),

    'business' => [
        'name'        => 'PT Dwi Damar Tirta',
        'alternate'   => ['DDT', 'Dwi Damar Tirta', 'PT DDT'],
        'description' => 'Perusahaan pengumpul dan pengangkut limbah B3 berizin KLHK di Batam sejak 2012, termasuk jasa pembersihan tangki kapal (tank cleaning).',
        'founded'     => '2012',
        'phone'       => '+62-778-2140021',
        'whatsapp'    => '+62-811-6933-777',
        'whatsapp_wa' => '628116933777',
        'email'       => 'admin@dwidamartirta.co.id',
        'street'      => 'Jalan Baru, Kabil',
        'locality'    => 'Kota Batam',
        'district'    => 'Nongsa',
        'region'      => 'Kepulauan Riau',
        'postal_code' => '29467',
        'country'     => 'ID',
        'maps_url'    => 'https://maps.app.goo.gl/GNR8urk5f5d7ta9u8',
        'latitude'    => 1.0748580317235472,
        'longitude'   => 104.1292457228056,
        'logo'        => '/assets/template/img/logo/logo dwi damar tirta.png',
        'image'       => '/assets/template/img/Hero/Hero1.webp',
        'instagram'   => 'https://www.instagram.com/dwidamartirta.id/',
        'area_served' => ['Batam', 'Kepulauan Riau'],
        'hours'       => [
            ['days' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'], 'opens' => '08:00', 'closes' => '17:00'],
            ['days' => ['Saturday'], 'opens' => '08:00', 'closes' => '12:00'],
        ],
    ],

    // Halaman yang masuk sitemap.xml (path relatif ke base_url)
    'sitemap' => [
        ['path' => '/',                                       'priority' => '1.0'],
        ['path' => '/pengelolaan-limbah-b3-batam',            'priority' => '0.9'],
        ['path' => '/transporter-pengumpul-limbah-b3-batam',  'priority' => '0.9'],
        ['path' => '/pembersihan-tangki-kapal-tank-cleaning', 'priority' => '0.9'],
        ['path' => '/faq-limbah-b3',                          'priority' => '0.8'],
        ['path' => '/pengajuan-limbah',                       'priority' => '0.8'],
        ['path' => '/layanan-kami',                           'priority' => '0.8'],
        ['path' => '/fasilitas',                              'priority' => '0.7'],
        ['path' => '/dokumen',                                'priority' => '0.7'],
        ['path' => '/kontak-kami',                            'priority' => '0.7'],
        ['path' => '/profil/tentang-kami',                    'priority' => '0.6'],
        ['path' => '/profil/visi-misi',                       'priority' => '0.4'],
        ['path' => '/profil/struktur-organisasi',             'priority' => '0.4'],
        ['path' => '/gallery',                                'priority' => '0.5'],
    ],
];
