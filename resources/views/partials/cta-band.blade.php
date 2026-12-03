{{-- Ajakan di bawah setiap halaman (dipanggil dari app.blade.php). Teks: lang/{id,en}/cta.php → band --}}
<section class="cta-band-wrap" aria-labelledby="cta-band-judul">
    <div class="container">
        <div class="cta-band">
            <div class="cta-band-stripe" aria-hidden="true"></div>
            <div class="cta-band-isi">
                <div>
                    <h2 id="cta-band-judul">{{ __('cta.band.judul') }}</h2>
                    <p>{{ __('cta.band.teks') }}</p>
                </div>
                <div class="cta-band-aksi">
                    <a href="{{ route('pengajuan.create') }}" class="cta-btn cta-btn-kuning">
                        <i class="iconbase ti tabler-clipboard-list" aria-hidden="true"></i>
                        {{ __('cta.ajukan_limbah') }}
                    </a>
                    <a href="https://wa.me/{{ config('seo.business.whatsapp_wa') }}" target="_blank" rel="noopener"
                        class="cta-btn cta-btn-garis">
                        <i class="iconbase ti tabler-brand-whatsapp" aria-hidden="true"></i>
                        {{ __('cta.whatsapp') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
