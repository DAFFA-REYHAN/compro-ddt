@use('App\Support\Kontak')
@extends('app')

@section('title', 'Tanya Jawab Limbah B3 Batam: Biaya, Izin, Lokasi | PT Dwi Damar Tirta')
@section('meta_description', 'Jawaban lengkap seputar limbah B3 di Batam: berapa biayanya, izin apa yang dibutuhkan, di mana lokasi kami, nomor WhatsApp, jenis limbah yang diterima, dan cara memulai kerja sama.')

@php
    $biz = config('seo.business');
    $groups = [
        'Biaya & kontak' => [
            ['q' => 'Berapa biaya pengelolaan limbah B3 di Batam?',
             'a' => 'Biaya dihitung per penawaran karena dipengaruhi jenis dan karakteristik limbah, volume atau tonase, jenis kemasan, frekuensi penjemputan, dan lokasi. Kirim informasi tersebut beserta foto limbah ke WhatsApp ' . $biz['whatsapp'] . ', lalu kami kirim penawaran tertulis.'],
            ['q' => 'Berapa nomor WhatsApp PT Dwi Damar Tirta?',
             'a' => 'WhatsApp ' . $biz['whatsapp'] . '. Telepon kantor ' . Kontak::teleponLengkap(' dan ') . '. Email ' . implode(', ', Kontak::email()) . '.'],
            ['q' => 'Di mana lokasi kantor PT Dwi Damar Tirta?',
             'a' => 'Kantor kami di ' . Kontak::alamat() . '. Gudang penyimpanan limbah B3 kami berada di Kawasan Pengelolaan Limbah Industri (KPLI) Kabil, Batam.'],
            ['q' => 'Jam berapa PT Dwi Damar Tirta buka?',
             'a' => 'Senin sampai Jumat pukul 08.00–17.00 WIB dan Sabtu pukul 08.00–12.00 WIB. Penjemputan di hari Minggu atau hari libur bisa diatur dengan penjadwalan khusus.'],
        ],
        'Layanan & jenis limbah' => [
            ['q' => 'Limbah B3 apa saja yang diterima?',
             'a' => 'Antara lain oli bekas, sludge oil, slop oil, oily water, aki bekas, copper slag, spent garnet, blasting sand, PS ball, majun terkontaminasi, paint sludge, ink sludge, kaleng dan drum bekas, serta coolant. Untuk jenis lain, kirim fotonya dan kami cek kesesuaiannya dengan izin kami.'],
            ['q' => 'Apakah ada tempat pembuangan limbah B3 terdekat di Batam?',
             'a' => 'Limbah B3 tidak boleh dibuang sembarangan atau diantar ke tempat pembuangan umum. Limbah harus diserahkan ke pengangkut dan pengumpul berizin. Kami menjemput langsung ke lokasi Anda di Batam, sehingga Anda tidak perlu mengantarkannya sendiri.'],
            ['q' => 'Apakah menerima scrap atau limbah non-B3?',
             'a' => 'Ya, kami juga menangani scrap industri non-B3 seperti besi, aluminium, tembaga, kertas/kardus, dan pallet kayu.'],
            ['q' => 'Apakah melayani sampah domestik atau sampah kantor?',
             'a' => 'Sampah domestik ditangani oleh perusahaan grup kami, PT Bukit Kabil Raya. Hubungi kami dan permintaan Anda akan kami teruskan.'],
            ['q' => 'Apakah melayani tank cleaning kapal?',
             'a' => 'Ya. Kami memiliki Persetujuan Teknis dan SLO dari KLHK untuk pengoperasian peralatan pencucian tangki kapal, termasuk penanganan sludge dan oily water hasil pembersihannya.'],
            ['q' => 'Apakah melayani di luar Kota Batam?',
             'a' => 'Layanan utama kami adalah Kota Batam. Untuk lokasi lain di Kepulauan Riau, silakan konsultasikan dulu jenis dan volume limbahnya.'],
        ],
        'Izin & dokumen' => [
            ['q' => 'Izin apa saja yang dimiliki PT Dwi Damar Tirta?',
             'a' => 'Antara lain Izin Lingkungan Pemerintah Kota Batam, Persetujuan Teknis dan SLO pengumpulan limbah B3 serta pengoperasian peralatan pencucian tangki kapal dari KLHK, Persetujuan Teknis dan SLO pengumpulan limbah B3 skala provinsi dari Pemerintah Provinsi Kepulauan Riau, dan izin angkutan untuk seluruh armada. Nomor dan salinannya ada di halaman Dokumen.'],
            ['q' => 'Apa itu manifest limbah B3?',
             'a' => 'Manifest adalah dokumen yang mencatat perpindahan limbah B3 dari penghasil ke pengangkut, pengumpul, sampai pengolah, termasuk jenis dan jumlahnya. Saat ini manifest dibuat secara elektronik. Setiap pengangkutan oleh DDT disertai manifest.'],
            ['q' => 'Kenapa tidak boleh menyerahkan limbah B3 ke pengepul tanpa izin?',
             'a' => 'Menurut PP No. 22 Tahun 2021, penghasil limbah B3 tetap bertanggung jawab atas limbahnya. Jika limbah diserahkan ke pihak tanpa izin lalu mencemari lingkungan, perusahaan penghasil ikut menanggung risiko sanksi administratif hingga pidana.'],
        ],
        'Cara memulai' => [
            ['q' => 'Bagaimana cara mulai kerja sama?',
             'a' => 'Pertama, kirim data limbah (jenis, volume, kemasan, lokasi). Kedua, kami kirim penawaran. Ketiga, setelah sepakat, kontrak ditandatangani dan jadwal penjemputan pertama diatur. Setelah itu penjemputan bisa rutin atau on-call sesuai kebutuhan.'],
            ['q' => 'Apakah bisa survei lokasi dulu?',
             'a' => 'Bisa. Untuk volume besar, jenis limbah yang beragam, atau pekerjaan tank cleaning, tim kami dapat melakukan survei ke lokasi sebelum memberikan penawaran.'],
        ],
    ];
    $allFaqs = array_merge(...array_values($groups));
@endphp

@push('styles')
    <link rel="stylesheet" href="{{ \App\Support\Aset::url('assets/css/layanan.css') }}" />
@endpush

@section('content')
    <section class="lyn-hero">
        <div class="container">
            @include('layanan._breadcrumb', ['crumbs' => [['name' => 'Tanya Jawab Limbah B3', 'path' => '/faq-limbah-b3']]])
            <h1>Tanya Jawab Seputar Limbah B3 di Batam</h1>
            <p class="lead text-body-secondary mt-3 mb-0" style="max-width: 760px;">
                Jawaban singkat untuk pertanyaan yang paling sering kami terima: biaya, izin, lokasi, jenis limbah,
                dan cara memulai kerja sama dengan PT Dwi Damar Tirta.
            </p>
        </div>
    </section>

    <section class="lyn-section">
        <div class="container" style="max-width: 900px;">
            {{-- Accordion per kelompok; JSON-LD FAQPage dibuat sekali untuk semua pertanyaan --}}
            @foreach ($groups as $title => $faqs)
                <h2 class="h4 {{ $loop->first ? '' : 'mt-5' }} mb-3">{{ $title }}</h2>
                @include('layanan._faq', ['faqs' => $faqs, 'faqId' => 'faq-g' . $loop->index, 'withSchema' => false])
            @endforeach
            @php
                $faqSchema = [
                    '@context' => 'https://schema.org',
                    '@type' => 'FAQPage',
                    'mainEntity' => array_map(fn($f) => [
                        '@type' => 'Question',
                        'name' => $f['q'],
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
                    ], $allFaqs),
                ];
            @endphp
            @push('head')
                <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
            @endpush
        </div>
    </section>

    @include('layanan._cta', ['ctaTitle' => 'Pertanyaan Anda belum terjawab?', 'waText' => 'Halo Dwi Damar Tirta, saya mau bertanya tentang limbah B3.'])
    @include('layanan._related', ['current' => '/faq-limbah-b3'])
@endsection
