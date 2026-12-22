<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="layout-navbar-fixed layout-wide" dir="ltr"
    data-skin="default" data-bs-theme="light" data-assets-path="{{ asset('assets/template') }}/"
    data-template="front-pages">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" /> -->

    {{-- Robots: default index/follow, bisa di-override --}}
    <meta name="robots" content="@yield('meta_robots', 'index, follow')" />
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-ETJ3THQ3LM"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());

        gtag('config', 'G-ETJ3THQ3LM');
    </script>

    <title>@yield('title', 'PT Dwi Damar Tirta: Pengelolaan Limbah B3 Profesional di Batam')</title>

    <meta name="description"
        content="@yield('meta_description', 'PT Dwi Damar Tirta melayani pengangkutan, pengumpulan, penyimpanan, dan pengiriman limbah B3 di Batam secara legal dan sesuai regulasi.')">
    {{-- Canonical (selalu https://www), Open Graph, JSON-LD LocalBusiness --}}
    @include('partials.seo-head')

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('/assets/template/img/logo/logo dwi damar tirta.png') }}" />


    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
        rel="stylesheet" />

    <!-- <link rel="stylesheet" href="{{ asset('/assets/template/vendor/fonts/iconify-icons.css') }}" /> -->
    <link rel="stylesheet" href="{{ asset('/assets/template/css/iconify.css') }}" />
    {{-- Ikon Tabler yang belum ada di iconify.css template --}}
    <link rel="stylesheet" href="{{ \App\Support\Aset::url('assets/css/icons-tambahan.css') }}" />

    <!-- Core CSS -->

    <link rel="stylesheet" href="{{ asset('/assets/template/vendor/libs/node-waves/node-waves.css') }}" />
    <link rel="stylesheet" href="{{ asset('/assets/template/vendor/libs/pickr/pickr-themes.css') }}" />
    <link rel="stylesheet" href="{{ asset('/assets/template/vendor/css/core.css') }}" defer />
    <link rel="stylesheet" href="{{ asset('/assets/template/css/demo.css') }}" />
    <link rel="stylesheet" href="{{ asset('/assets/template/vendor/css/pages/front-page.css') }}" />
    <link rel="stylesheet" href="{{ \App\Support\Aset::url('assets/css/app.css') }}" />
    <link rel="stylesheet" href="{{ \App\Support\Aset::url('assets/css/navbar.css') }}" />
    <link rel="stylesheet" href="{{ \App\Support\Aset::url('assets/css/navbar-rapi.css') }}" />



    <!-- Vendors CSS -->
    <!-- <link rel="stylesheet" href="{{ asset('/assets/template/vendor/libs/nouislider/nouislider.css') }}" /> -->
    <link rel="stylesheet" href="{{ asset('/assets/template/vendor/libs/swiper/swiper.css') }}" media="print"
        onload="this.media='all'">

    <!-- Page CSS -->
    @stack('styles')
    <!-- <link rel="stylesheet" href="{{ asset('/assets/template/vendor/css/pages/front-page-landing.css') }}" />
    <link rel="stylesheet" href="{{ asset('/assets/template/vendor/css/pages/ui-carousel.css') }}" /> -->

    <!-- Helpers -->
    <script src="{{ asset('/assets/template/vendor/js/helpers.js') }}" defer></script>
    <script src="{{ asset('/assets/template/vendor/js/template-customizer.js') }}" defer></script>
    <script src="{{ asset('/assets/template/js/front-config.js') }}" defer></script>

    {{-- Slot untuk schema / OG / JSON-LD tambahan per halaman --}}
    @stack('head')


</head>

<body style="scrollbar-behavior: smooth !important;">
    <!-- <script src="{{ asset('/assets/template/vendor/js/dropdown-hover.js') }}"></script> -->
    <!-- <script src="{{ asset('/assets/template/vendor/js/mega-dropdown.js') }}"></script> -->

    @include('partials.navbar')

    <div data-bs-spy="scroll" class="scrollspy-example">
        <main>
            @yield('content')
            @if (!request()->is('kontak-kami'))
                {{-- CTA --}}
                <section class="py-5">
                    <div class="container text">
                        <div
                            class="d-flex flex-column flex-md-row align-items-center align-items-md-center justify-content-between gap-3 p-4 rounded-3 border">
                            <div class="text-center text-md-start">
                                <h5 class="mb-1">
                                    {{ __('about.cta_title') }}
                                </h5>
                                <p class="mb-0 text-muted">
                                    {{ __('about.cta_text') }}
                                </p>
                            </div>
                            <div class="text-center text-md-start">
                                <a href="{{ url('/kontak-kami') }}" class="btn btn-primary px-4">
                                    {{ __('about.cta_button') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </section>
            @endif
        </main>
    </div>

    @include('partials.footer')

    <!-- Core JS -->
    <script src="{{ asset('/assets/template/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('/assets/template/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ \App\Support\Aset::url('assets/js/app.js') }}"></script>
    <script src="{{ \App\Support\Aset::url('assets/js/navbar.js') }}"></script>
    <!-- <script src="{{ asset('/assets/template/vendor/libs/node-waves/node-waves.js') }}"></script> -->
    <script src="{{ asset('/assets/template/vendor/libs/pickr/pickr.js') }}"></script>

    <!-- Vendors JS -->
    <!-- <script src="{{ asset('/assets/template/vendor/libs/nouislider/nouislider.js') }}"></script> -->
    <!-- <script src="{{ asset('/assets/template/vendor/libs/swiper/swiper.js') }}"></script> -->

    <style>
        .floating-actions {
            position: fixed;
            right: 1.25rem;
            bottom: 4rem;
            display: flex;
            align-items: flex-end;
            gap: 0.75rem;
            /* sedikit diperbesar agar touch target tidak terlalu rapat */
            z-index: 1080;
            opacity: 0;
            visibility: hidden;
            transition: opacity .18s ease, visibility .18s ease;
        }

        /* Tombol utama Hubungi Kami */
        .fab-main {
            width: 4rem;
            height: 4rem;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #25D366;
            color: #fff;
            border: none;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
            cursor: pointer;
        }

        .fab-main i {
            font-size: 1.6rem;
        }

        /* Menu Hubungi Kami */
        .fab-wrapper {
            position: relative;
        }

        .fab-menu {
            position: absolute;
            right: 0;
            bottom: 3.4rem;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 0.4rem;
            opacity: 0;
            visibility: hidden;
            transform: translateY(6px);
            transition: opacity .18s ease, visibility .18s ease, transform .18s ease;
        }

        .fab-menu.open {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .fab-item {
            display: inline-flex;
            align-items: center;
            border-radius: 999px;
            background: #ffffff;
            color: #111827;
            font-size: .9rem;
            padding: .45rem .9rem;
            /* sedikit diperbesar untuk touch target */
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.18);
            border: none;
            cursor: pointer;
            white-space: nowrap;
            text-decoration: none;
        }

        a.fab-item:hover,
        a.fab-item:focus { color: #111827; }

        .fab-item i {
            font-size: 1.3rem;
            margin-left: 0.45rem;
        }

        .fab-label {
            font-size: .85rem;
        }

        /* Tombol scroll top */
        .btn-scroll-top {
            width: 2.9rem;
            height: 2.9rem;
            border-radius: 999px;
            border: none;
            background: #0d6efd;
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.22);
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transform: translateY(6px);
            transition: opacity .18s ease, visibility .18s ease, transform .18s ease;
        }

        .btn-scroll-top.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .btn-scroll-top i {
            font-size: 1.4rem;
        }

        @media (max-width: 575.98px) {
            .floating-actions {
                right: 1rem;
                bottom: 1rem;
                gap: 0.55rem;
            }
        }
    </style>

    <div class="floating-actions" id="floatingActions" aria-live="polite">
        <!-- Tombol scroll top -->
        <button type="button" class="btn-scroll-top" id="btnScrollTop" aria-label="Kembali ke atas halaman">
            <i class="iconbase ti tabler-arrow-up" aria-hidden="true"></i>
        </button>

        <!-- Hubungi Kami -->
        <div class="fab-wrapper">
            <div class="fab-menu" id="fabMenu" role="menu" aria-label="Pilihan cara menghubungi PT Dwi Damar Tirta">
                @foreach (\App\Support\Kontak::whatsapp() as $wa)
                    <a class="fab-item" role="menuitem" target="_blank" rel="noopener"
                        aria-label="Hubungi {{ $wa['nama'] }} via WhatsApp"
                        href="{{ \App\Support\Kontak::waLink($wa['nomor'], $wa['pesan'] ?: 'Halo Dwi Damar Tirta, saya ingin bertanya tentang layanan.') }}">
                        <span class="fab-label">WhatsApp {{ $wa['nama'] }}</span>
                        <i class="iconbase ti tabler-brand-whatsapp" style="color:#25D366;" aria-hidden="true"></i>
                    </a>
                @endforeach

                <button type="button" class="fab-item" role="menuitem" aria-label="Kirim email ke PT Dwi Damar Tirta"
                    onclick="window.location.href='mailto:info@dwidamartirta.co.id?subject=Permintaan%20Informasi%20Layanan'">
                    <span class="fab-label">Email</span>
                    <i class="iconbase ti tabler-mail" aria-hidden="true"></i>
                </button>

                <button type="button" class="fab-item" role="menuitem" aria-label="Buka halaman formulir quotation"
                    onclick="window.location.href='{{ route('contact') }}'">
                    <span class="fab-label">Get Quotation</span>
                    <i class="iconbase ti tabler-file-text" aria-hidden="true"></i>
                </button>
            </div>

            <button type="button" class="fab-main btn-lg" id="btnFabMain" aria-label="Buka menu Hubungi kami"
                aria-expanded="false" aria-controls="fabMenu">
                <i class="iconbase ti tabler-messages" aria-hidden="true"></i>
            </button>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const floating = document.getElementById('floatingActions');
            const btnFabMain = document.getElementById('btnFabMain');
            const fabMenu = document.getElementById('fabMenu');
            const fabScrollTop = document.getElementById('btnScrollTop');
            const heroSection = document.getElementById('hero');

            let triggerOffset = 200;
            if (heroSection) {
                triggerOffset = heroSection.offsetTop + heroSection.offsetHeight;
            }

            window.addEventListener('scroll', function () {
                if (window.scrollY > triggerOffset) {
                    floating.style.opacity = '1';
                    floating.style.visibility = 'visible';
                    fabScrollTop.classList.add('show');
                } else {
                    floating.style.opacity = '0';
                    floating.style.visibility = 'hidden';
                    fabScrollTop.classList.remove('show');
                    fabMenu.classList.remove('open');
                    btnFabMain.setAttribute('aria-expanded', 'false');
                    btnFabMain.innerHTML = '<i class="iconbase ti tabler-messages" aria-hidden="true"></i>';
                }
            });

            let isOpen = false;
            btnFabMain.addEventListener('click', function () {
                isOpen = !isOpen;
                fabMenu.classList.toggle('open', isOpen);
                btnFabMain.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                btnFabMain.innerHTML = isOpen
                    ? '<i class="iconbase ti tabler-x" aria-hidden="true"></i>'
                    : '<i class="iconbase ti tabler-messages" aria-hidden="true"></i>';
            });

            fabScrollTop.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });

            document.addEventListener('click', function (e) {
                if (!e.target.closest('.floating-actions')) {
                    isOpen = false;
                    fabMenu.classList.remove('open');
                    btnFabMain.setAttribute('aria-expanded', 'false');
                    btnFabMain.innerHTML = '<i class="iconbase ti tabler-messages" aria-hidden="true"></i>';
                }
            });
        });
    </script>

    @stack('scripts')
</body>

</html>