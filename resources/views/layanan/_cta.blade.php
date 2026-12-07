@use('App\Support\Kontak')
{{-- Blok ajakan kontak. Param opsional: $ctaTitle, $waText --}}
@php
    $biz = config('seo.business');
    $waText = $waText ?? 'Halo Dwi Damar Tirta, saya ingin minta penawaran pengelolaan limbah B3.';
@endphp
<section class="lyn-cta">
    <div class="container">
        <div class="lyn-cta-box">
            <div>
                <h2 class="h3 fw-bold text-white mb-2">{{ $ctaTitle ?? 'Minta penawaran hari ini' }}</h2>
                <p class="mb-0 text-white-75">
                    Kirim jenis limbah, perkiraan volume, kemasan, dan lokasi penjemputan. Tim kami membalas di jam
                    operasional (Senin–Jumat 08.00–17.00, Sabtu 08.00–12.00 WIB).
                </p>
            </div>
            <div class="lyn-cta-actions">
                <a class="btn btn-light btn-lg" href="{{ route('pengajuan.create') }}">
                    <i class="iconbase ti tabler-clipboard-list me-1"></i> Isi Form Pengajuan
                </a>
                <a class="btn btn-success btn-lg" target="_blank" rel="noopener"
                    href="https://wa.me/{{ $biz['whatsapp_wa'] }}?text={{ rawurlencode($waText) }}">
                    <i class="iconbase ti tabler-brand-whatsapp me-1"></i> WhatsApp {{ $biz['whatsapp'] }}
                </a>
                <a class="btn btn-outline-light btn-lg" href="tel:{{ Kontak::tel(Kontak::telepon()) }}">
                    <i class="iconbase ti tabler-phone me-1"></i> {{ Kontak::telepon() }}
                </a>
            </div>
        </div>
    </div>
</section>
