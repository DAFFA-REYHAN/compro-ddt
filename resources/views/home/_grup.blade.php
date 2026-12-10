{{-- Grup perusahaan (slider otomatis). Daftar perusahaan & logo diatur di config/grup.php --}}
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

        <div class="grup-slider" data-aos="fade-up" data-aos-delay="100" data-label-slide="{{ __('home.grupSlide') }}"
            role="region" aria-roledescription="carousel" aria-label="{{ __('home.grupTitle') }}">
            <button type="button" class="grup-slider__nav grup-slider__nav--prev" aria-label="{{ __('home.grupPrev') }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg>
            </button>

            <div class="grup-slider__viewport">
                <div class="grup-slider__track">
                    @foreach ($grup as $p)
                        @php
                            $adaLogo = ! empty($p['logo']) && is_file(public_path($p['logo']));
                            $bidang = $en ? ($p['bidang_en'] ?? null) : ($p['bidang_id'] ?? null);
                            $inisial = collect(preg_split('/\s+/', preg_replace('/^(PT\.?|CV\.?)\s+/i', '', $p['nama'])))
                                ->reject(fn ($k) => in_array($k, ['&', 'dan']))
                                ->take(2)->map(fn ($k) => mb_substr($k, 0, 1))->implode('');
                            $tag = ! empty($p['url']) ? 'a' : 'div';
                        @endphp
                        <div class="grup-slider__slide" role="group" aria-roledescription="slide"
                            aria-label="{{ $loop->iteration }} / {{ $loop->count }}">
                            <{{ $tag }} class="grup-kartu"
                                @if ($tag === 'a') href="{{ $p['url'] }}" target="_blank" rel="noopener" @endif>
                                <div class="grup-kartu__logo">
                                    @if ($adaLogo)
                                        <img src="{{ \App\Support\Aset::url($p['logo']) }}" alt="Logo {{ $p['nama'] }}" loading="lazy" draggable="false">
                                    @else
                                        <span class="grup-kartu__inisial" aria-hidden="true">{{ $inisial }}</span>
                                    @endif
                                </div>
                                <div class="grup-kartu__nama">{{ $p['nama'] }}</div>
                                @if ($bidang)
                                    <div class="grup-kartu__bidang">{{ $bidang }}</div>
                                @endif
                                @if ($tag === 'a')
                                    <span class="grup-kartu__link">
                                        {{ __('home.grupKunjungi') }}
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17L17 7M9 7h8v8"/></svg>
                                    </span>
                                @endif
                            </{{ $tag }}>
                        </div>
                    @endforeach
                </div>
            </div>

            <button type="button" class="grup-slider__nav grup-slider__nav--next" aria-label="{{ __('home.grupNext') }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>
            </button>

            <div class="grup-slider__dots" role="tablist"></div>
        </div>
    </div>
</section>

@push('scripts')
<script>
/* Slider grup: loop tanpa ujung, geser otomatis, berhenti saat hover/fokus, bisa di-swipe. */
(function () {
    document.querySelectorAll('.grup-slider').forEach(function (slider) {
        var viewport = slider.querySelector('.grup-slider__viewport');
        var track = slider.querySelector('.grup-slider__track');
        var dotsWrap = slider.querySelector('.grup-slider__dots');
        var asli = Array.prototype.slice.call(track.children);
        var n = asli.length;
        if (n < 2) { slider.classList.add('is-statis'); return; }

        var JEDA = 3500, reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var perView = 3, index = 0, timer = null, sibuk = false;

        // Duplikat slide di depan & belakang supaya bisa berputar tanpa ujung
        asli.forEach(function (s) { var c = s.cloneNode(true); c.setAttribute('aria-hidden', 'true'); c.classList.add('is-klon'); track.appendChild(c); });
        asli.slice().reverse().forEach(function (s) { var c = s.cloneNode(true); c.setAttribute('aria-hidden', 'true'); c.classList.add('is-klon'); track.insertBefore(c, track.firstChild); });
        var semua = Array.prototype.slice.call(track.children);

        // Titik navigasi
        var dots = asli.map(function (_, i) {
            var d = document.createElement('button');
            d.type = 'button'; d.className = 'grup-slider__dot'; d.setAttribute('aria-label', (slider.dataset.labelSlide || 'Slide') + ' ' + (i + 1));
            d.addEventListener('click', function () { ke(n + i - Math.floor(perView / 2)); mulai(); });
            dotsWrap.appendChild(d);
            return d;
        });

        function hitungPerView() {
            var w = viewport.clientWidth;
            perView = w < 576 ? 1 : (w < 992 ? 2 : 3);
            slider.style.setProperty('--per-view', perView);
        }
        function geser(animasi) {
            var lebar = semua[0].getBoundingClientRect().width;
            track.style.transition = animasi && !reduceMotion ? '' : 'none';
            track.style.transform = 'translate3d(' + (-index * lebar) + 'px,0,0)';
            var tengah = index + Math.floor(perView / 2);
            semua.forEach(function (s, i) { s.classList.toggle('is-aktif', perView > 1 ? i === tengah : i === index); });
            var aktif = ((tengah - n) % n + n) % n;
            dots.forEach(function (d, i) { d.classList.toggle('is-aktif', i === aktif); d.setAttribute('aria-current', i === aktif ? 'true' : 'false'); });
        }
        function ke(i) {
            if (sibuk) return;
            index = i; sibuk = !reduceMotion; geser(true);
            if (reduceMotion) normalkan();
        }
        function normalkan() {
            sibuk = false;
            // jaga posisi tetap di salinan tengah (n-1 … 2n-2), lompat tanpa animasi
            if (index >= 2 * n - 1) { index -= n; geser(false); }
            else if (index < n - 1) { index += n; geser(false); }
        }
        track.addEventListener('transitionend', function (e) { if (e.target === track) normalkan(); });

        function berikut() { ke(index + 1); }
        function sebelum() { ke(index - 1); }
        function mulai() { berhenti(); if (!reduceMotion) timer = setInterval(berikut, JEDA); }
        function berhenti() { clearInterval(timer); timer = null; }

        slider.querySelector('.grup-slider__nav--next').addEventListener('click', function () { berikut(); mulai(); });
        slider.querySelector('.grup-slider__nav--prev').addEventListener('click', function () { sebelum(); mulai(); });
        slider.addEventListener('mouseenter', berhenti);
        slider.addEventListener('mouseleave', mulai);
        slider.addEventListener('focusin', berhenti);
        slider.addEventListener('focusout', mulai);
        document.addEventListener('visibilitychange', function () { document.hidden ? berhenti() : mulai(); });

        // Swipe / drag
        var x0 = null, dx = 0;
        viewport.addEventListener('pointerdown', function (e) { if (sibuk) return; x0 = e.clientX; dx = 0; berhenti(); });
        window.addEventListener('pointermove', function (e) {
            if (x0 === null) return;
            dx = e.clientX - x0;
            var lebar = semua[0].getBoundingClientRect().width;
            track.style.transition = 'none';
            track.style.transform = 'translate3d(' + (-index * lebar + dx) + 'px,0,0)';
        });
        window.addEventListener('pointerup', function () {
            if (x0 === null) return;
            x0 = null;
            if (Math.abs(dx) > 40) { dx < 0 ? berikut() : sebelum(); } else { geser(true); }
            mulai();
        });
        viewport.addEventListener('click', function (e) { if (Math.abs(dx) > 5) { e.preventDefault(); e.stopPropagation(); } }, true);

        window.addEventListener('resize', function () { hitungPerView(); geser(false); });

        hitungPerView();
        index = n - Math.floor(perView / 2);   // slide pertama ada di tengah
        geser(false);
        mulai();
    });
})();
</script>
@endpush
@endif
