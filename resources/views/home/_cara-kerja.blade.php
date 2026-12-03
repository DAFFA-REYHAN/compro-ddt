{{-- Beranda: alur pengajuan sampai manifest. Teks: lang/{id,en}/cta.php → cara --}}
<section class="ck-section" id="cara-kerja" aria-labelledby="ck-judul">
    <div class="container">
        <div class="ck-head">
            <div>
                <span class="section-subtitle">{{ __('cta.cara.badge') }}</span>
                <h2 id="ck-judul" class="ck-judul">{{ __('cta.cara.judul') }}</h2>
            </div>
            <p class="ck-teks">{{ __('cta.cara.teks') }}</p>
        </div>

        <ol class="ck-alur">
            @foreach (__('cta.cara.langkah') as $i => $langkah)
                <li class="ck-langkah">
                    <span class="ck-no" aria-hidden="true">{{ $i + 1 }}</span>
                    <h3>{{ $langkah['judul'] }}</h3>
                    <p>{{ $langkah['teks'] }}</p>
                </li>
            @endforeach
        </ol>

        <div class="ck-aksi">
            <a href="{{ route('pengajuan.create') }}" class="cta-btn cta-btn-utama">
                <i class="iconbase ti tabler-clipboard-list" aria-hidden="true"></i>
                {{ __('cta.ajukan_limbah') }}
            </a>
            <span class="ck-note">{{ __('cta.hero_note') }}</span>
        </div>
    </div>
</section>
