{{-- Grup perusahaan. Daftar perusahaan & logo diatur di config/grup.php --}}
@php
    $grup = config('grup', []);
    $en = app()->getLocale() === 'en';
@endphp

@if (count($grup))
<section class="section-padding grup-section">
    <div class="container">
        <div class="section-header text-center mb-5" data-aos="fade-up">
            <span class="section-subtitle">{{ __('home.grupBadge') }}</span>
            <h2 class="section-title">{{ __('home.grupTitle') }}</h2>
            <p class="section-desc">{{ __('home.grupDesc') }}</p>
        </div>

        <div class="grup-grid" data-aos="fade-up" data-aos-delay="100">
            @foreach ($grup as $p)
                @php
                    $adaLogo = ! empty($p['logo']) && is_file(public_path($p['logo']));
                    $bidang = $en ? ($p['bidang_en'] ?? null) : ($p['bidang_id'] ?? null);
                    $inisial = collect(preg_split('/\s+/', preg_replace('/^(PT\.?|CV\.?)\s+/i', '', $p['nama'])))
                        ->reject(fn ($k) => in_array($k, ['&', 'dan']))
                        ->take(2)->map(fn ($k) => mb_substr($k, 0, 1))->implode('');
                    $tag = ! empty($p['url']) ? 'a' : 'div';
                @endphp
                <{{ $tag }} class="grup-kartu"
                    @if ($tag === 'a') href="{{ $p['url'] }}" target="_blank" rel="noopener" @endif>
                    <div class="grup-kartu__logo">
                        @if ($adaLogo)
                            <img src="{{ \App\Support\Aset::url($p['logo']) }}" alt="Logo {{ $p['nama'] }}" loading="lazy">
                        @else
                            <span class="grup-kartu__inisial" aria-hidden="true">{{ $inisial }}</span>
                        @endif
                    </div>
                    <div class="grup-kartu__nama">{{ $p['nama'] }}</div>
                    @if ($bidang)
                        <div class="grup-kartu__bidang">{{ $bidang }}</div>
                    @endif
                </{{ $tag }}>
            @endforeach
        </div>
    </div>
</section>
@endif
