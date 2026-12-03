<section class="hero-clean" id="beranda">
    <div class="container">
        <div class="row align-items-center min-vh-100 py-5">

            {{-- Kolom konten teks --}}
            <div class="col-lg-6">
                <div class="hero-content text-center text-md-start">

                    {{-- Eyebrow / badge: bagus untuk konteks lokal --}}
                    <p class="hero-badge" data-aos="fade-right">
                        <span class="badge-dot"></span>
                        <span>{{ __('home.badgeHero') }}</span>
                    </p>

                    {{-- H1 utama halaman (SEO) --}}
                    <h1 class="hero-title text-center text-md-start">
                        {{ __('home.heroTitle') }}
                    </h1>

                    {{-- Subheading --}}
                    <p class="hero-desc text-justify" data-aos="fade-right" data-aos-delay="200">
                        {{ __('home.heroSubTitle') }}
                    </p>

                    {{-- CTA utama --}}
                    <div class="hero-desc" data-aos="fade-right" data-aos-delay="300">
                        <div class="hero-cta">
                            <a href="{{ route('pengajuan.create') }}" class="cta-btn cta-btn-utama">
                                <i class="iconbase ti tabler-clipboard-list" aria-hidden="true"></i>
                                {{ __('cta.ajukan_limbah') }}
                            </a>
                            <a href="#cara-kerja" class="cta-btn cta-btn-ghost">{{ __('cta.cara.badge') }}</a>
                            <p class="hero-cta-note">{{ __('cta.hero_note') }}</p>
                        </div>
                    </div>
                    <div class="hero-trust" data-aos="fade-up" data-aos-delay="350">
                        <div class="row g-3 hero-trust-row">
                            <div class="col-12 col-md-4">
                                <div class="card hero-trust-card h-100">
                                    <div class="card-body d-flex align-items-center gap-3 text-center border rounded">
                                        <div>
                                            <span
                                                class="hero-trust-label d-block">{{ __('home.experience_label') }}</span>
                                            <span
                                                class="hero-trust-value d-block">{{ __('home.experience_value') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-4">
                                <div class="card hero-trust-card h-100">
                                    <div class="card-body d-flex align-items-center gap-3 text-center border rounded">
                                        <div>
                                            <span class="hero-trust-label d-block">{{ __('home.clients_label') }}</span>
                                            <span class="hero-trust-value d-block">{{ __('home.clients_value') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-4">
                                <div class="card hero-trust-card h-100">
                                    <div class="card-body d-flex align-items-center gap-3 text-center border rounded">
                                        <div>
                                            <span class="hero-trust-label d-block">{{ __('home.license_label') }}</span>
                                            {{-- Ganti tombol "Perizinan Kami" lama: seluruh kartu menuju halaman dokumen --}}
                                            <a href="{{ url('/dokumen') }}"
                                                class="hero-trust-value d-block stretched-link text-decoration-none">{{ __('home.license_value') }}</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>
            </div>

            {{-- Kolom visual --}}
            <div class="col-lg-6">
                <div class="hero-image" data-aos="fade-left" data-aos-delay="200">
                    <div class="image-wrapper position-relative">
                        <img src="{{ asset('assets/template/img/Hero/Hero6.webp') }}"
                            alt="Kantor PT Dwi Damar Tirta dan armada pengangkutan limbah B3 di Batam" loading="lazy">


                        {{-- Tagline sedikit di bawah logo --}}
                        <div class="hero-tagline-card">
                            <p class="hero-tagline-text mb-0 fw-bolder fst-italic">
                                " New Spirit With Better Services "
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

</section>
