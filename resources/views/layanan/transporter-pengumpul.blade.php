@extends('app')

@section('title', 'Transporter & Pengumpul Limbah B3 Batam Berizin | PT Dwi Damar Tirta')
@section('meta_description', 'Jasa transporter dan pengumpul limbah B3 di Batam dengan armada berizin: truk tangki 24 ton, wing box, crane. Penjemputan terjadwal atau on-call, manifest elektronik. Termasuk oli bekas.')

@php
    $base = config('seo.base_url');
    $faqs = [
        ['q' => 'Apa beda transporter dan pengumpul limbah B3?',
         'a' => 'Transporter (pengangkut) memindahkan limbah B3 dari penghasil ke fasilitas lain dengan kendaraan berizin. Pengumpul mengumpulkan dan menyimpan sementara limbah B3 dari berbagai penghasil sebelum diserahkan ke pemanfaat atau pengolah. PT Dwi Damar Tirta menjalankan keduanya, jadi Anda cukup berurusan dengan satu vendor.'],
        ['q' => 'Apakah bisa jemput oli bekas di Batam?',
         'a' => 'Bisa. Oli bekas, sludge oil, dan oily water dapat dijemput dengan truk tangki (kapasitas 24 ton) atau dalam drum/IBC menggunakan truk bak atau wing box, sesuai volume dan kemasan di lokasi Anda.'],
        ['q' => 'Berapa minimal volume untuk penjemputan?',
         'a' => 'Tidak ada patokan tunggal karena tergantung jenis limbah dan jarak. Untuk volume kecil biasanya dijadwalkan bersama rute penjemputan lain agar biayanya efisien. Kirim data volume Anda dan kami sarankan jadwal paling hemat.'],
        ['q' => 'Seberapa cepat limbah bisa dijemput?',
         'a' => 'Untuk pelanggan dengan kontrak, penjemputan bisa dijadwalkan rutin atau on-call. Untuk pelanggan baru, penjemputan dilakukan setelah kontrak dan data limbah lengkap. Hubungi kami untuk perkiraan jadwal yang tersedia.'],
        ['q' => 'Apakah setiap pengangkutan disertai manifest?',
         'a' => 'Ya. Setiap pengangkutan limbah B3 disertai manifest elektronik yang mencatat jenis, jumlah, asal, pengangkut, dan tujuan limbah. Dokumen ini dibutuhkan untuk pelaporan perusahaan Anda.'],
    ];
    $serviceSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => 'Transporter dan Pengumpul Limbah B3 Batam',
        'serviceType' => 'Pengangkutan limbah B3',
        'description' => 'Pengangkutan dan pengumpulan limbah B3 dengan armada berizin dan manifest elektronik untuk perusahaan di Batam.',
        'provider' => ['@id' => $base . '/#organization'],
        'areaServed' => ['@type' => 'City', 'name' => 'Batam'],
        'url' => $base . '/transporter-pengumpul-limbah-b3-batam',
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
                ['name' => 'Transporter & Pengumpul Limbah B3', 'path' => '/transporter-pengumpul-limbah-b3-batam'],
            ]])
            <div class="row g-4 align-items-center">
                <div class="col-lg-7">
                    <h1>Transporter &amp; Pengumpul Limbah B3 Berizin di Batam</h1>
                    <p class="lead text-body-secondary mt-3">
                        Butuh vendor angkut limbah B3 yang dokumennya beres? DDT menjemput limbah B3 padat maupun cair
                        langsung dari lokasi Anda dengan armada berizin, lengkap dengan manifest elektronik di setiap
                        pengangkutan, lalu menyimpannya di gudang pengumpulan berizin kami di KPLI Kabil.
                    </p>
                    <ul class="lyn-chips">
                        <li><i class="iconbase ti tabler-truck"></i> Izin angkutan seluruh armada</li>
                        <li><i class="iconbase ti tabler-file-text"></i> Manifest elektronik</li>
                        <li><i class="iconbase ti tabler-calendar"></i> Terjadwal atau on-call</li>
                        <li><i class="iconbase ti tabler-droplet"></i> Truk tangki 24 ton</li>
                    </ul>
                    <a class="btn btn-success btn-lg" target="_blank" rel="noopener"
                        href="https://wa.me/{{ config('seo.business.whatsapp_wa') }}?text={{ rawurlencode('Halo Dwi Damar Tirta, saya butuh jasa angkut limbah B3.') }}">
                        <i class="iconbase ti tabler-brand-whatsapp me-1"></i> Jadwalkan Penjemputan
                    </a>
                </div>
                <div class="col-lg-5">
                    <img src="{{ asset('assets/template/img/layanan-kami/1.png') }}" width="640" height="480"
                        alt="Truk transporter limbah B3 berizin PT Dwi Damar Tirta" fetchpriority="high">
                </div>
            </div>
        </div>
    </section>

    <section class="lyn-section">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6">
                    <h2>Armada pengangkut limbah B3</h2>
                    <p>Setiap jenis limbah butuh kendaraan yang berbeda. Armada kami dipilih sesuai bentuk limbah dan kemasannya:</p>
                    <div class="table-responsive">
                        <table class="table lyn-table align-middle">
                            <thead><tr><th>Armada</th><th>Kapasitas</th><th>Cocok untuk</th></tr></thead>
                            <tbody>
                                <tr><td>Truk tangki</td><td>24 ton</td><td>Oli bekas, sludge oil, slop oil, oily water dalam bentuk curah</td></tr>
                                <tr><td>Truk wing box</td><td>20 ton</td><td>Limbah dalam drum, jumbo bag, dan IBC yang perlu tertutup</td></tr>
                                <tr><td>Truk bak crane</td><td>20 / 10 ton</td><td>Kemasan berat, kontainer, dan material besar</td></tr>
                                <tr><td>Truk bak terbuka</td><td>20 ton</td><td>Copper slag, spent garnet, blasting sand, scrap</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <p class="small text-muted">Detail armada dan peralatan ada di halaman <a href="{{ url('/fasilitas') }}">Fasilitas &amp; Armada</a>.</p>
                </div>
                <div class="col-lg-6">
                    <h2>Yang Anda dapatkan di setiap penjemputan</h2>
                    <ul class="lyn-check">
                        <li>Pengecekan kemasan, simbol, dan label B3 sebelum dimuat</li>
                        <li>Manifest elektronik limbah B3 untuk setiap pengangkutan</li>
                        <li>Pengemudi dan kru terlatih penanganan tumpahan dan keadaan darurat</li>
                        <li>Bongkar muat terkendali di gudang berizin KPLI Kabil</li>
                        <li>Pengiriman lanjutan ke pemanfaat/pengolah limbah B3 berizin</li>
                        <li>Dokumen pendukung untuk pelaporan pengelolaan limbah B3 perusahaan Anda</li>
                        <li>Perlindungan asuransi pencemaran lingkungan hingga Rp5 miliar</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    @include('layanan._alur', [
        'judul'    => 'Cara kerja penjemputan limbah B3',
        'subjudul' => 'Dari pengajuan sampai dokumen di tangan Anda, setiap langkah tercatat dan sesuai regulasi.',
        'ctaForm'  => true,
        'langkah'  => [
            ['ikon' => 'form',    'judul' => 'Kirim pengajuan', 'teks' => 'Isi form pengajuan atau chat WhatsApp: jenis limbah, perkiraan volume, kemasan, dan lokasi penjemputan.', 'hasil' => 'Sekitar 3 menit'],
            ['ikon' => 'cek',     'judul' => 'Penawaran & jadwal', 'teks' => 'Kami cek kesesuaian limbah dengan izin kami, mengirim penawaran tertulis, lalu menyepakati jadwal angkut.', 'hasil' => 'Penawaran tertulis'],
            ['ikon' => 'kemasan', 'judul' => 'Persiapan di lokasi', 'teks' => 'Limbah dikemas dan diberi simbol serta label B3 sesuai karakteristiknya sebelum dimuat.', 'hasil' => 'Kemasan & label B3'],
            ['ikon' => 'truk',    'judul' => 'Penjemputan armada berizin', 'teks' => 'Truk berizin angkutan limbah B3 datang sesuai jadwal, sekali angkut maupun rutin.', 'hasil' => 'Manifest elektronik'],
            ['ikon' => 'dokumen', 'judul' => 'Dokumen untuk pelaporan', 'teks' => 'Limbah dibawa ke gudang berizin kami di KPLI Kabil, dan Anda menerima dokumen pengangkutan untuk pelaporan.', 'hasil' => 'Siap dilaporkan'],
        ],
    ])

    <section class="lyn-section lyn-alt">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6">
                    <h2>Cara memilih vendor transporter limbah B3</h2>
                    <p>Sebelum menandatangani kontrak dengan perusahaan pengangkut limbah B3 mana pun, cek hal-hal berikut:</p>
                    <ol>
                        <li><strong>Izin angkutan limbah B3</strong> untuk setiap kendaraan yang akan datang ke lokasi Anda.</li>
                        <li><strong>Izin/persetujuan teknis pengumpulan</strong> bila vendor juga menyimpan limbah, beserta SLO-nya.</li>
                        <li><strong>Tujuan akhir limbah</strong>: harus ke pemanfaat atau pengolah yang berizin, dibuktikan dengan kontrak.</li>
                        <li><strong>Manifest elektronik</strong> diterbitkan untuk setiap pengangkutan.</li>
                        <li><strong>Asuransi</strong> yang menanggung risiko pencemaran saat pengangkutan.</li>
                    </ol>
                    <p class="mb-0">Semua dokumen tersebut milik DDT bisa Anda periksa di halaman <a href="{{ url('/dokumen') }}">Dokumen &amp; Perizinan</a>.</p>
                </div>
                <div class="col-lg-6">
                    <h2>Industri yang kami layani</h2>
                    <div class="row g-3">
                        <div class="col-6"><div class="lyn-card"><i class="iconbase ti tabler-building-factory"></i><h3>Manufaktur &amp; elektronik</h3><p>Sludge, majun, kemasan bekas bahan kimia, coolant.</p></div></div>
                        <div class="col-6"><div class="lyn-card"><i class="iconbase ti tabler-ship"></i><h3>Galangan kapal</h3><p>Spent garnet, copper slag, paint sludge, oily water.</p></div></div>
                        <div class="col-6"><div class="lyn-card"><i class="iconbase ti tabler-gas-station"></i><h3>Oil &amp; gas</h3><p>Sludge oil, slop oil, oli bekas, oily water.</p></div></div>
                        <div class="col-6"><div class="lyn-card"><i class="iconbase ti tabler-truck-delivery"></i><h3>Logistik &amp; bengkel</h3><p>Oli bekas, aki bekas, majun terkontaminasi.</p></div></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="lyn-section">
        <div class="container">
            <h2>Pertanyaan seputar pengangkutan limbah B3</h2>
            @include('layanan._faq', ['faqs' => $faqs, 'faqId' => 'faq-transporter'])
        </div>
    </section>

    @include('layanan._cta', ['waText' => 'Halo Dwi Damar Tirta, saya butuh jasa angkut limbah B3.'])
    @include('layanan._related', ['current' => '/transporter-pengumpul-limbah-b3-batam'])
@endsection
