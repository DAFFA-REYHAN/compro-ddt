@extends('app')

@section('title', 'Tank Cleaning Kapal Batam | Jasa Pembersihan Tangki Kapal - PT Dwi Damar Tirta')
@section('meta_description', 'Jasa tank cleaning (pembersihan tangki kapal) di Batam dengan persetujuan teknis & SLO KLHK. Pengosongan residu, pencucian, pengeringan, dan penanganan sludge serta oily water secara legal.')

@php
    $base = config('seo.base_url');
    $faqs = [
        ['q' => 'Apakah jasa tank cleaning kapal harus berizin?',
         'a' => 'Ya. Residu dari tangki kapal (sludge, slop oil, oily water) termasuk limbah B3, sehingga kegiatan pencucian tangki dan penanganan limbahnya memerlukan persetujuan teknis dan SLO. PT Dwi Damar Tirta memiliki Persetujuan Teknis dan SLO dari KLHK untuk kegiatan pengumpulan limbah B3 dan pengoperasian peralatan pencucian tangki kapal.'],
        ['q' => 'Tangki apa saja yang bisa dibersihkan?',
         'a' => 'Tangki bahan bakar, tangki oli, slop tank, sludge tank, dan tangki limbah cair di kapal, serta tangki penyimpanan di fasilitas industri. Metode pembersihan ditentukan setelah inspeksi awal sesuai jenis muatan sebelumnya.'],
        ['q' => 'Ke mana limbah hasil tank cleaning dibawa?',
         'a' => 'Sludge dan oily water hasil pembersihan diangkut dengan armada berizin (termasuk truk tangki 24 ton), disimpan sementara di gudang berizin kami di KPLI Kabil, lalu dikirim ke pemanfaat atau pengolah limbah B3 berizin. Semua tercatat dalam manifest elektronik.'],
        ['q' => 'Berapa biaya tank cleaning kapal di Batam?',
         'a' => 'Biaya bergantung pada jumlah dan volume tangki, jenis serta ketebalan residu, akses ke tangki, dan volume limbah yang harus diangkut. Kirim data kapal dan tangki melalui WhatsApp +62 811-6933-777 untuk survei dan penawaran.'],
    ];
    $serviceSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => 'Tank Cleaning Kapal di Batam',
        'alternateName' => 'Pembersihan tangki kapal',
        'serviceType' => 'Tank cleaning',
        'description' => 'Pembersihan tangki kapal dan tangki industri beserta pengangkutan dan pengelolaan limbah B3 hasil pembersihan.',
        'provider' => ['@id' => $base . '/#organization'],
        'areaServed' => ['@type' => 'City', 'name' => 'Batam'],
        'url' => $base . '/pembersihan-tangki-kapal-tank-cleaning',
    ];
@endphp

@push('head')
    <script type="application/ld+json">{!! json_encode($serviceSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush

@push('styles')
    <link rel="stylesheet" href="{{ \App\Support\Aset::url('assets/css/layanan.css') }}" />
@endpush

@section('content')
    <section class="lyn-hero">
        <div class="container">
            @include('layanan._breadcrumb', ['crumbs' => [
                ['name' => 'Pengelolaan Limbah B3 Batam', 'path' => '/pengelolaan-limbah-b3-batam'],
                ['name' => 'Tank Cleaning Kapal', 'path' => '/pembersihan-tangki-kapal-tank-cleaning'],
            ]])
            <div class="row g-4 align-items-center">
                <div class="col-lg-7">
                    <h1>Jasa Tank Cleaning &amp; Pembersihan Tangki Kapal di Batam</h1>
                    <p class="lead text-body-secondary mt-3">
                        Satu vendor dari tangki sampai dokumen: tim DDT membersihkan tangki kapal dan tangki industri,
                        lalu mengangkut dan mengelola sludge serta oily water hasilnya secara legal. Kegiatan ini didukung
                        Persetujuan Teknis dan SLO dari KLHK untuk pengoperasian peralatan pencucian tangki kapal.
                    </p>
                    <ul class="lyn-chips">
                        <li><i class="iconbase ti tabler-shield-check"></i> Persetujuan teknis &amp; SLO tank cleaning (KLHK)</li>
                        <li><i class="iconbase ti tabler-droplet"></i> Truk tangki 24 ton</li>
                        <li><i class="iconbase ti tabler-file-text"></i> Manifest elektronik</li>
                    </ul>
                    <a class="btn btn-success btn-lg" target="_blank" rel="noopener"
                        href="https://wa.me/{{ config('seo.business.whatsapp_wa') }}?text={{ rawurlencode('Halo Dwi Damar Tirta, saya butuh jasa tank cleaning.') }}">
                        <i class="iconbase ti tabler-brand-whatsapp me-1"></i> Jadwalkan Survei Tangki
                    </a>
                </div>
                <div class="col-lg-5">
                    <img src="{{ asset('assets/template/img/layanan-kami/2.png') }}" width="640" height="480"
                        alt="Pekerjaan tank cleaning tangki kapal oleh PT Dwi Damar Tirta di Batam" fetchpriority="high">
                </div>
            </div>
        </div>
    </section>

    <section class="lyn-section">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6">
                    <h2>Proses tank cleaning</h2>
                    <ol class="lyn-steps">
                        <li><strong>Inspeksi awal</strong>Kami cek jenis muatan sebelumnya, volume residu, dan akses tangki untuk menentukan metode yang paling sesuai.</li>
                        <li><strong>Persiapan kerja aman</strong>Izin kerja, isolasi tangki, ventilasi, dan pengukuran gas sebelum petugas masuk ke ruang terbatas.</li>
                        <li><strong>Pengosongan residu</strong>Sisa muatan, sludge, dan slop dipompa atau dikeluarkan dari tangki.</li>
                        <li><strong>Pencucian &amp; pengeringan</strong>Dinding dan dasar tangki dicuci hingga bersih, lalu dikeringkan.</li>
                        <li><strong>Penanganan limbah</strong>Sludge dan oily water diangkut dengan armada berizin dan dikelola sampai pengolah akhir, lengkap dengan manifest.</li>
                    </ol>
                </div>
                <div class="col-lg-6">
                    <h2>Kapan tangki perlu dibersihkan?</h2>
                    <ul class="lyn-check">
                        <li>Sebelum docking, perbaikan, atau pekerjaan panas (hot work) di galangan</li>
                        <li>Pergantian jenis muatan atau bahan bakar</li>
                        <li>Persiapan inspeksi kelas atau survei tangki</li>
                        <li>Endapan sludge mulai mengganggu sistem bahan bakar</li>
                        <li>Penutupan atau alih fungsi tangki penyimpanan di darat</li>
                    </ul>
                    <h2 class="mt-4">Jenis tangki</h2>
                    <ul class="lyn-check lyn-cols-2">
                        <li>Fuel oil tank</li>
                        <li>Lube oil tank</li>
                        <li>Slop tank</li>
                        <li>Sludge tank</li>
                        <li>Bilge &amp; oily water tank</li>
                        <li>Tangki penyimpanan industri</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="lyn-section lyn-alt">
        <div class="container">
            <h2>Pertanyaan seputar tank cleaning</h2>
            @include('layanan._faq', ['faqs' => $faqs, 'faqId' => 'faq-tank'])
        </div>
    </section>

    @include('layanan._cta', ['ctaTitle' => 'Jadwalkan survei tangki', 'waText' => 'Halo Dwi Damar Tirta, saya butuh jasa tank cleaning.'])
    @include('layanan._related', ['current' => '/pembersihan-tangki-kapal-tank-cleaning'])
@endsection
