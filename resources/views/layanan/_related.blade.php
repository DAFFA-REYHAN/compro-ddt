{{-- Tautan internal antar halaman layanan. Param: $current (path halaman aktif) --}}
@php
    $pages = [
        ['path' => '/pengelolaan-limbah-b3-batam', 'icon' => 'tabler-recycle', 'title' => 'Pengelolaan Limbah B3 Batam', 'text' => 'Alur lengkap dari penjemputan, penyimpanan berizin, sampai pengolah akhir.'],
        ['path' => '/transporter-pengumpul-limbah-b3-batam', 'icon' => 'tabler-truck', 'title' => 'Transporter & Pengumpul Limbah B3', 'text' => 'Armada berizin, manifest elektronik, penjemputan terjadwal atau on-call.'],
        ['path' => '/pembersihan-tangki-kapal-tank-cleaning', 'icon' => 'tabler-droplet', 'title' => 'Tank Cleaning Kapal', 'text' => 'Pembersihan tangki kapal dan tangki industri beserta penanganan limbahnya.'],
        ['path' => '/faq-limbah-b3', 'icon' => 'tabler-help-circle', 'title' => 'Tanya Jawab Limbah B3', 'text' => 'Biaya, dokumen, jenis limbah, dan cara memulai kerja sama.'],
    ];
@endphp
<section class="section-padding pt-0">
    <div class="container">
        <h2 class="h4 fw-bold mb-4">Layanan terkait</h2>
        <div class="row g-3">
            @foreach ($pages as $p)
                @continue($p['path'] === $current)
                <div class="col-md-4">
                    <a href="{{ url($p['path']) }}" class="lyn-related card h-100 text-decoration-none">
                        <div class="card-body">
                            <i class="iconbase ti {{ $p['icon'] }} text-primary fs-3 mb-2 d-block"></i>
                            <h3 class="h6 fw-bold mb-1">{{ $p['title'] }}</h3>
                            <p class="small text-muted mb-0">{{ $p['text'] }}</p>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
