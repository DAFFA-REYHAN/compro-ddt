@extends('app')

@section('title', 'Pengelolaan Limbah B3 Batam | Berizin KLHK Sejak 2012 - PT Dwi Damar Tirta')
@section('meta_description', 'Jasa pengelolaan limbah B3 di Batam: penjemputan, pengangkutan berizin, penyimpanan di gudang KPLI Kabil, hingga pengiriman ke pengolah berizin. Manifest lengkap. Hubungi via WhatsApp.')

@php
    $base = config('seo.base_url');
    $faqs = [
        ['q' => 'Perusahaan pengelola limbah B3 di Batam yang berizin apa saja?',
         'a' => 'Pastikan vendor memiliki izin/persetujuan teknis pengumpulan limbah B3 dan SLO, izin angkutan untuk setiap armada, serta kontrak dengan pemanfaat atau pengolah akhir yang berizin. PT Dwi Damar Tirta memegang persetujuan teknis dan SLO pengumpulan limbah B3 dari KLHK serta Pemerintah Provinsi Kepulauan Riau. Salinan dokumen dapat dilihat di halaman Dokumen.'],
        ['q' => 'Berapa biaya pengelolaan limbah B3 di Batam?',
         'a' => 'Biaya tidak dipukul rata karena bergantung pada jenis dan karakteristik limbah, volume atau tonase, jenis kemasan, frekuensi penjemputan, serta lokasi. Kirimkan data tersebut (foto limbah dan kemasan sangat membantu) melalui WhatsApp +62 811-6933-777 dan kami kirimkan penawaran tertulis.'],
        ['q' => 'Apakah PT Dwi Damar Tirta mengolah limbah B3 sendiri?',
         'a' => 'Kegiatan kami adalah pengumpulan dan pengangkutan limbah B3. Limbah disimpan sementara di gudang berizin kami di KPLI Kabil, Batam, lalu dikirim ke perusahaan pemanfaat atau pengolah limbah B3 berizin yang menjadi mitra kami. Setiap tahap tercatat dalam manifest.'],
        ['q' => 'Dokumen apa yang saya terima setelah limbah diangkut?',
         'a' => 'Anda menerima manifest elektronik limbah B3 untuk setiap pengangkutan, ditambah dokumen pendukung yang diperlukan untuk pelaporan kinerja pengelolaan limbah B3 perusahaan Anda kepada instansi lingkungan hidup.'],
        ['q' => 'Apakah melayani limbah domestik atau sampah kantor?',
         'a' => 'PT Dwi Damar Tirta khusus menangani limbah B3 dan scrap industri. Untuk limbah domestik (sampah rumah tangga dan sampah kantor), layanan ditangani oleh perusahaan grup kami, PT Bukit Kabil Raya. Hubungi kami dan kami teruskan permintaan Anda.'],
        ['q' => 'Area mana saja yang dilayani?',
         'a' => 'Seluruh Kota Batam, termasuk kawasan industri Batamindo/Muka Kuning, Kabil, Tanjung Uncang, Batu Ampar, Sekupang, Batu Aji, dan kawasan galangan kapal. Untuk wilayah lain di Kepulauan Riau, silakan konsultasikan terlebih dahulu.'],
    ];
    $serviceSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => 'Pengelolaan Limbah B3 di Batam',
        'serviceType' => 'Pengumpulan dan pengangkutan limbah B3',
        'description' => 'Penjemputan, pengangkutan, penyimpanan sementara berizin, dan pengiriman limbah B3 ke pemanfaat/pengolah berizin untuk perusahaan di Batam.',
        'provider' => ['@id' => $base . '/#organization'],
        'areaServed' => ['@type' => 'City', 'name' => 'Batam'],
        'url' => $base . '/pengelolaan-limbah-b3-batam',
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
            @include('layanan._breadcrumb', ['crumbs' => [['name' => 'Pengelolaan Limbah B3 Batam', 'path' => '/pengelolaan-limbah-b3-batam']]])
            <div class="row g-4 align-items-center">
                <div class="col-lg-7">
                    <h1>Pengelolaan Limbah B3 di Batam: Berizin, Terdokumentasi, Sejak 2012</h1>
                    <p class="lead text-body-secondary mt-3">
                        PT Dwi Damar Tirta (DDT) membantu pabrik, galangan kapal, dan perusahaan oil &amp; gas di Batam
                        menyerahkan limbah B3 secara legal: kami jemput di lokasi Anda, angkut dengan armada berizin,
                        simpan sementara di gudang berizin, lalu kirim ke pemanfaat atau pengolah akhir yang berizin.
                    </p>
                    <ul class="lyn-chips">
                        <li><i class="iconbase ti tabler-shield-check"></i> Persetujuan teknis &amp; SLO KLHK</li>
                        <li><i class="iconbase ti tabler-building-warehouse"></i> 4 gudang di KPLI Kabil (±4.300 m²)</li>
                        <li><i class="iconbase ti tabler-certificate"></i> ISO 9001, 14001, 45001</li>
                        <li><i class="iconbase ti tabler-umbrella"></i> Asuransi pencemaran s.d. Rp5 miliar</li>
                    </ul>
                    <div class="d-flex flex-wrap gap-2">
                        <a class="btn btn-success btn-lg" target="_blank" rel="noopener"
                            href="https://wa.me/{{ config('seo.business.whatsapp_wa') }}?text={{ rawurlencode('Halo Dwi Damar Tirta, saya ingin minta penawaran pengelolaan limbah B3.') }}">
                            <i class="iconbase ti tabler-brand-whatsapp me-1"></i> Minta Penawaran
                        </a>
                        <a class="btn btn-outline-primary btn-lg" href="{{ url('/dokumen') }}">Lihat Izin &amp; Dokumen</a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <img src="{{ \App\Support\Aset::url('assets/template/img/Hero/Hero1.webp') }}" width="640" height="360"
                        alt="Gedung kantor dan gudang pengelolaan limbah B3 PT Dwi Damar Tirta di Batam" fetchpriority="high">
                </div>
            </div>
        </div>
    </section>

    <section class="lyn-section">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6">
                    <h2>Apa itu limbah B3 dan kenapa harus diserahkan ke pihak berizin?</h2>
                    <p>
                        Limbah B3 (bahan berbahaya dan beracun) adalah sisa kegiatan usaha yang karena sifat, konsentrasi,
                        atau jumlahnya dapat mencemari lingkungan dan membahayakan kesehatan, misalnya oli bekas, sludge,
                        majun terkontaminasi, aki bekas, atau kemasan bekas bahan kimia.
                    </p>
                    <p>
                        Berdasarkan PP No. 22 Tahun 2021, penghasil limbah B3 tetap bertanggung jawab sampai limbahnya
                        dikelola dengan benar. Karena itu limbah hanya boleh diserahkan kepada pengangkut, pengumpul,
                        dan pengolah yang memiliki izin, dan setiap perpindahan harus tercatat dalam manifest.
                        Menyerahkan limbah ke pihak tanpa izin berisiko sanksi bagi perusahaan Anda sendiri.
                    </p>
                </div>
                <div class="col-lg-6">
                    <h2>Jenis limbah yang kami terima</h2>
                    <ul class="lyn-check lyn-cols-2">
                        <li>Oli bekas (used oil)</li>
                        <li>Sludge oil &amp; slop oil</li>
                        <li>Oily water</li>
                        <li>Aki bekas</li>
                        <li>Copper slag</li>
                        <li>Spent garnet, blasting sand, PS ball</li>
                        <li>Majun / contaminated rag</li>
                        <li>Paint sludge &amp; ink sludge</li>
                        <li>Kaleng &amp; drum bekas (empty can/drum)</li>
                        <li>Coolant dan limbah sejenis</li>
                    </ul>
                    <p class="small text-muted mb-0">
                        Kami juga menerima scrap industri non-B3 (besi, aluminium, tembaga, kertas/kardus, pallet kayu).
                        Jenis lain? Kirim fotonya, kami cek kesesuaiannya dengan izin kami.
                    </p>
                </div>
            </div>
        </div>
    </section>

    @include('layanan._alur', [
        'judul'    => 'Alur pengelolaan limbah B3 bersama DDT',
        'subjudul' => 'Lima langkah dari konsultasi sampai dokumen pelaporan. Anda cukup menyiapkan limbahnya, sisanya kami urus.',
        'ctaForm'  => true,
        'langkah'  => [
            ['ikon' => 'cek',       'judul' => 'Konsultasi & identifikasi', 'teks' => 'Anda kirim jenis, volume, dan foto limbah. Kami tentukan kode limbah, kemasan, dan jadwal.', 'hasil' => 'Penawaran tertulis'],
            ['ikon' => 'kemasan',   'judul' => 'Pengemasan & pelabelan', 'teks' => 'Limbah dikemas dan diberi simbol serta label B3 sesuai karakteristiknya.', 'hasil' => 'Label B3 sesuai aturan'],
            ['ikon' => 'truk',      'judul' => 'Penjemputan dengan manifest', 'teks' => 'Armada berizin menjemput di lokasi Anda; manifest elektronik diterbitkan untuk setiap pengangkutan.', 'hasil' => 'Manifest elektronik'],
            ['ikon' => 'gudang',    'judul' => 'Penyimpanan sementara berizin', 'teks' => 'Limbah disimpan di gudang kami di KPLI Kabil yang dilengkapi APAR, spill kit, safety shower, dan alarm.', 'hasil' => 'Gudang KPLI Kabil'],
            ['ikon' => 'daurulang', 'judul' => 'Pengiriman ke pengolah akhir', 'teks' => 'Limbah dikirim ke pemanfaat/pengolah berizin mitra kami, dan Anda menerima dokumen untuk pelaporan.', 'hasil' => 'Dokumen untuk pelaporan'],
        ],
    ])

    <section class="lyn-section lyn-alt">
        <div class="container">
            <h2>Kenapa perusahaan di Batam memilih DDT</h2>
            <div class="row g-3">
                <div class="col-sm-6 col-lg-3"><div class="lyn-card"><i class="iconbase ti tabler-file-certificate"></i><h3>Izin lengkap</h3><p>Persetujuan teknis &amp; SLO pengumpulan limbah B3 dari KLHK dan Pemprov Kepri, plus izin angkutan seluruh armada.</p></div></div>
                <div class="col-sm-6 col-lg-3"><div class="lyn-card"><i class="iconbase ti tabler-building-warehouse"></i><h3>Kapasitas gudang besar</h3><p>Empat gudang penyimpanan di KPLI Kabil dengan total luas sekitar 4.300 m².</p></div></div>
                <div class="col-sm-6 col-lg-3"><div class="lyn-card"><i class="iconbase ti tabler-truck"></i><h3>Armada sendiri</h3><p>Truk bak, wing box, crane, dan truk tangki 24 ton untuk limbah padat maupun cair.</p></div></div>
                <div class="col-sm-6 col-lg-3"><div class="lyn-card"><i class="iconbase ti tabler-clock-hour-4"></i><h3>Berpengalaman sejak 2012</h3><p>Melayani industri manufaktur, galangan kapal, logistik, dan oil &amp; gas di Batam.</p></div></div>
            </div>
        </div>
    </section>

    <section class="lyn-section">
        <div class="container">
            <h2>Layanan yang tersedia</h2>
            <div class="row g-3 mb-4">
                <div class="col-md-4"><a class="lyn-card d-block text-decoration-none" href="{{ url('/transporter-pengumpul-limbah-b3-batam') }}"><i class="iconbase ti tabler-truck"></i><h3>Transporter &amp; pengumpul limbah B3</h3><p>Penjemputan terjadwal atau on-call dengan armada berizin.</p></a></div>
                <div class="col-md-4"><a class="lyn-card d-block text-decoration-none" href="{{ url('/pembersihan-tangki-kapal-tank-cleaning') }}"><i class="iconbase ti tabler-droplet"></i><h3>Tank cleaning kapal</h3><p>Pembersihan tangki kapal beserta penanganan sludge dan oily water.</p></a></div>
                <div class="col-md-4"><a class="lyn-card d-block text-decoration-none" href="{{ url('/layanan-kami') }}"><i class="iconbase ti tabler-file-description"></i><h3>Konsultasi lingkungan</h3><p>Pendampingan kepatuhan pengelolaan limbah dan program CSR.</p></a></div>
            </div>
            <div class="lyn-note">
                <strong>Mencari jasa angkut sampah domestik di Batam?</strong>
                Sampah rumah tangga dan sampah kantor ditangani oleh perusahaan grup kami, <strong>PT Bukit Kabil Raya</strong>.
                <a href="{{ url('/kontak-kami') }}">Hubungi kami</a> dan permintaan Anda akan kami teruskan.
            </div>
        </div>
    </section>

    <section class="lyn-section lyn-alt">
        <div class="container">
            <h2>Pertanyaan yang sering diajukan</h2>
            @include('layanan._faq', ['faqs' => $faqs, 'faqId' => 'faq-pengelolaan'])
            <p class="mt-3 mb-0"><a href="{{ url('/faq-limbah-b3') }}">Lihat semua tanya jawab limbah B3 →</a></p>
        </div>
    </section>

    @include('layanan._cta')
    @include('layanan._related', ['current' => '/pengelolaan-limbah-b3-batam'])
@endsection
