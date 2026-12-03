<nav class="navbar-custom" aria-label="Navigasi utama">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">

            {{-- Logo --}}
            <a href="{{ url('/') }}" class="navbar-brand-custom">
                <img src="{{ asset('assets/template/img/logo/logo dwi damar tirta.webp') }}" alt="PT Dwi Damar Tirta">
                <span class="d-none d-md-inline">Dwi Damar Tirta</span>
                <span class="d-md-none">DDT</span>
            </a>

            {{-- NAV LINKS DESKTOP --}}
            <ul class="nav-links d-none d-lg-flex" id="navLinksDesktop">

                {{-- Beranda --}}
                <li class="nav-link-item">
                    <a href="{{ url('/') }}" class="nav-link-custom {{ Request::is('/') ? 'active' : '' }}">
                        <i class="iconbase ti tabler-home" ></i>
                        {{ __('nav.home') }}
                    </a>
                </li>

                {{-- Profil (Dropdown) --}}
                <li class="nav-link-item has-dropdown">
                    <a href="{{ url('/profil/tentang-kami') }}"
                        class="nav-link-custom {{ Request::is('profil*') ? 'active' : '' }}">
                        <i class="iconbase ti tabler-user-circle" ></i>
                        {{ __('nav.profile') }}
                        <i class="iconbase ti tabler-chevron-down" style="font-size:0.85rem;" ></i>
                    </a>
                    <div class="dropdown-menu-custom">
                        <a href="{{ url('/profil/tentang-kami') }}" class="dropdown-item-custom">
                            <i class="iconbase ti tabler-info-circle text-primary" ></i>
                            {{ __('nav.about') }}
                        </a>
                        <a href="{{ url('/profil/visi-misi') }}" class="dropdown-item-custom">
                            <i class="iconbase ti tabler-target-arrow text-success" ></i>
                            {{ __('nav.vissionMission') }}
                        </a>
                        <a href="{{ url('/profil/struktur-organisasi') }}" class="dropdown-item-custom">
                            <i class="iconbase ti tabler-hierarchy-3 text-warning" ></i>
                            {{ __('nav.structureOrganization') }}
                        </a>
                    </div>
                </li>

                {{-- Pengolahan (Dropdown) --}}
                <li class="nav-link-item has-dropdown">
                    <a href="{{ url('/layanan-kami') }}"
                        class="nav-link-custom {{ Request::is('layanan-kami')||Request::is('fasilitas')||Request::is('pengelolaan-limbah-b3-batam')||Request::is('transporter-pengumpul-limbah-b3-batam')||Request::is('pembersihan-tangki-kapal-tank-cleaning')||Request::is('faq-limbah-b3') ? 'active' : '' }}">
                        <i class="iconbase ti tabler-recycle" ></i>
                        {{ __('nav.service') }}
                        <i class="iconbase ti tabler-chevron-down" style="font-size:0.85rem;" ></i>
                    </a>
                    <div class="dropdown-menu-custom">
                        <a href="{{ url('/layanan-kami') }}" class="dropdown-item-custom">
                            <i class="iconbase ti tabler-settings-cog text-primary" ></i>
                            {{ __('nav.service') }}
                        </a>
                        <a href="{{ url('/pengelolaan-limbah-b3-batam') }}" class="dropdown-item-custom">
                            <i class="iconbase ti tabler-recycle text-success" ></i>
                            {{ __('nav.svc_management') }}
                        </a>
                        <a href="{{ url('/transporter-pengumpul-limbah-b3-batam') }}" class="dropdown-item-custom">
                            <i class="iconbase ti tabler-truck text-info" ></i>
                            {{ __('nav.svc_transporter') }}
                        </a>
                        <a href="{{ url('/pembersihan-tangki-kapal-tank-cleaning') }}" class="dropdown-item-custom">
                            <i class="iconbase ti tabler-droplet text-warning" ></i>
                            {{ __('nav.svc_tank') }}
                        </a>
                        <a href="{{ url('/fasilitas') }}" class="dropdown-item-custom">
                            <i class="iconbase ti tabler-building-factory-2 text-success" ></i>
                            {{ __('nav.facility') }}
                        </a>
                        <a href="{{ url('/faq-limbah-b3') }}" class="dropdown-item-custom">
                            <i class="iconbase ti tabler-help-circle text-primary" ></i>
                            {{ __('nav.faq') }}
                        </a>
                        <a href="{{ route('pengajuan.create') }}" class="dropdown-item-custom">
                            <i class="iconbase ti tabler-clipboard-list text-danger" ></i>
                            {{ __('nav.pengajuan') }}
                        </a>
                    </div>
                </li>

                {{-- Dokumen (Dropdown) --}}
                <li class="nav-link-item">
                    <a href="{{ url('/dokumen') }}" class="nav-link-custom {{ Request::is('dokumen') ? 'active' : '' }}">
                        <i class="iconbase ti tabler-file-certificate" ></i>
                        {{ __('nav.document') }}
                    </a>
                </li>
                <!-- <li class="nav-link-item has-dropdown">
                    <a href="{{ url('/dokumen/legal') }}"
                        class="nav-link-custom {{ Request::is('dokumen*') ? 'active' : '' }}">
                        <i class="iconbase ti tabler-file-certificate" ></i>
                        {{ __('nav.document') }}
                        <i class="iconbase ti tabler-chevron-down" style="font-size:0.85rem;" ></i>
                    </a>
                    <div class="dropdown-menu-custom">
                        <a href="{{ url('/dokumen/legal') }}" class="dropdown-item-custom">
                            <i class="iconbase ti tabler-shield-check text-success" ></i>
                            {{ __('nav.legal') }}
                        </a>
                        <a href="{{ url('/dokumen/rekomendasi') }}" class="dropdown-item-custom">
                            <i class="iconbase ti tabler-file-description text-primary" ></i>
                            {{ __('nav.recomendation') }}
                        </a>
                        <a href="{{ url('/dokumen/kerjasama') }}" class="dropdown-item-custom">
                            <i class="iconbase ti tabler-heart-handshake text-info" ></i>
                            {{ __('nav.partnership') }}
                        </a>
                        <a href="{{ url('/dokumen/asuransi') }}" class="dropdown-item-custom">
                            <i class="iconbase ti tabler-shield-half text-warning" ></i>
                            {{ __('nav.insurence') }}
                        </a>
                        <a href="{{ url('/dokumen/prestasi') }}" class="dropdown-item-custom">
                            <i class="iconbase ti tabler-trophy text-danger" ></i>
                            {{ __('nav.achievment') }}
                        </a>
                    </div>
                </li> -->

                {{-- Gallery --}}
                <li class="nav-link-item">
                    <a href="{{ url('/gallery') }}"
                        class="nav-link-custom {{ Request::is('gallery') ? 'active' : '' }}">
                        <i class="iconbase ti tabler-library-photo" ></i>
                        {{ __('nav.gallery') }}
                    </a>
                </li>

                {{-- Language Switcher (Desktop) --}}
                @php $locale = app()->getLocale(); @endphp
                <li class="nav-link-item has-dropdown">
                    <button type="button" class="nav-link-custom nav-link-button">
                        @if ($locale === 'en')
                            <img src="{{ asset('assets/template/img/language/ENG.png') }}" alt="English"
                                style="width:20px;height:auto;border-radius:3px;">

                        @else
                            <img src="{{ asset('assets/template/img/language/IND.png') }}" alt="Bahasa Indonesia"
                                style="width:20px;height:auto;border-radius:3px;">
                        @endif
                        <i class="iconbase ti tabler-chevron-down" style="font-size:0.85rem;" ></i>
                    </button>
                    <div class="dropdown-menu-custom">
                        <a href="{{ route('set-locale', 'id') }}" class="dropdown-item-custom">
                            <img src="{{ asset('assets/template/img/language/IND.png') }}" alt="Bahasa Indonesia"
                                style="width:20px;height:auto;border-radius:3px;">
                            <span>Indonesia</span>
                        </a>
                        <a href="{{ route('set-locale', 'en') }}" class="dropdown-item-custom">
                            <img src="{{ asset('assets/template/img/language/ENG.png') }}" alt="English"
                                style="width:20px;height:auto;border-radius:3px;">
                            <span>English</span>
                        </a>
                    </div>
                </li>

                {{-- CTA utama: form pengajuan + ikon ke halaman kontak --}}
                <li class="nav-link-item nav-cta-group">
                    <a href="{{ url('/kontak-kami') }}" class="nav-cta-kontak {{ Request::is('kontak-kami') ? 'active' : '' }}"
                        title="{{ __('nav.contact') }}" aria-label="{{ __('nav.contact') }}">
                        <i class="iconbase ti tabler-phone" aria-hidden="true"></i>
                    </a>
                    <a href="{{ route('pengajuan.create') }}" class="btn-nav-cta">
                        <i class="iconbase ti tabler-clipboard-list" aria-hidden="true"></i>
                        {{ __('cta.ajukan') }}
                    </a>
                </li>
            </ul>

            {{-- TOGGLE MOBILE --}}
            <button class="mobile-menu-toggle d-lg-none" id="mobileMenuToggle" type="button"
                aria-label="Buka navigasi">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</nav>

{{-- SIDEBAR MOBILE --}}
<div class="mobile-sidebar" id="mobileSidebar" >
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="sidebar-content">
        {{-- Header --}}
        <div class="sidebar-header">
            <img src="{{ asset('assets/template/img/logo/logo dwi damar tirta.webp') }}" alt="PT Dwi Damar Tirta">
            <h5 class="mb-0 text-white">Dwi Damar Tirta</h5>
            <button class="sidebar-close" id="sidebarClose" type="button" aria-label="Tutup menu">
                <i class="iconbase ti tabler-x" ></i>
            </button>
        </div>

        {{-- Menu --}}
        <ul class="sidebar-menu">

            {{-- Beranda --}}
            <li>
                <a href="{{ url('/') }}" class="{{ Request::is('/') ? 'active' : '' }}">
                    <i class="iconbase ti tabler-home" ></i>
                    <span>{{ __('nav.home') }}</span>
                </a>
            </li>

            {{-- Profil --}}
            <li class="has-submenu">
                <button type="button" class="menu-toggle {{ Request::is('profil*') ? 'active' : '' }}">
                    <i class="iconbase ti tabler-user-circle" ></i>
                    <span class="ms-2">{{ __('nav.profile') }}</span>
                    <span class="arrow-icon">
                        <i class="iconbase ti tabler-chevron-right" ></i>
                    </span>
                </button>
                <ul class="submenu">
                    <li>
                        <a href="{{ url('/profil/tentang-kami') }}">
                            {{ __('nav.about') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/profil/visi-misi') }}">
                            {{ __('nav.vissionMission') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/profil/struktur-organisasi') }}">
                            {{ __('nav.structureOrganization') }}
                        </a>
                    </li>
                </ul>
            </li>

            {{-- Pengolahan --}}
            <li class="has-submenu">
                <button type="button" class="menu-toggle {{ Request::is('pengolahan*') ? 'active' : '' }}">
                    <i class="iconbase ti tabler-recycle" ></i>
                    <span class="ms-2">{{ __('nav.service') }}</span>
                    <span class="arrow-icon">
                        <i class="iconbase ti tabler-chevron-right" ></i>
                    </span>
                </button>
                <ul class="submenu">
                    <li>
                        <a href="{{ url('/layanan-kami') }}">
                            {{ __('nav.service') }}
                        </a>
                    </li>
                    <li><a href="{{ url('/pengelolaan-limbah-b3-batam') }}">{{ __('nav.svc_management') }}</a></li>
                    <li><a href="{{ url('/transporter-pengumpul-limbah-b3-batam') }}">{{ __('nav.svc_transporter') }}</a></li>
                    <li><a href="{{ url('/pembersihan-tangki-kapal-tank-cleaning') }}">{{ __('nav.svc_tank') }}</a></li>
                    <li>
                        <a href="{{ url('/fasilitas') }}">
                            {{ __('nav.facility') }}
                        </a>
                    </li>
                    <li><a href="{{ url('/faq-limbah-b3') }}">{{ __('nav.faq') }}</a></li>
                    <li><a href="{{ route('pengajuan.create') }}">{{ __('nav.pengajuan') }}</a></li>
                </ul>
            </li>

            {{-- Dokumen --}}
            <li >
                <a href="{{ url('/dokumen') }}" class="{{ Request::is('dokumen*') ? 'active' : '' }}">
                    <i class="iconbase ti tabler-file-certificate" ></i>
                    <span>{{ __('nav.document') }}</span>
                </a>
            </li>
              

            {{-- Gallery --}}
            <li>
                <a href="{{ url('/gallery') }}" class="{{ Request::is('gallery') ? 'active' : '' }}">
                    <i class="iconbase ti tabler-library-photo" ></i>
                    <span>{{ __('nav.gallery') }}</span>
                </a>
            </li>

            {{-- Language Switcher (Mobile) --}}
            <li>
                <span class="text-muted small px-4">Language:</span>
                <div class="d-flex align-items-center justify-content-start px-4 py-2 gap-2">
                    <a href="{{ route('set-locale', 'id') }}"
                        class="badge rounded-pill d-flex align-items-center gap-1
               {{ app()->getLocale() === 'id' ? 'bg-primary text-white' : 'bg-light text-dark' }}">
                        <img src="{{ asset('assets/template/img/language/IND.png') }}" alt="Bahasa Indonesia"
                            style="width:18px;height:auto;border-radius:3px;">
                        ID
                    </a>
                    <a href="{{ route('set-locale', 'en') }}"
                        class="badge rounded-pill d-flex align-items-center gap-1
               {{ app()->getLocale() === 'en' ? 'bg-primary text-white' : 'bg-light text-dark' }}">
                        <img src="{{ asset('assets/template/img/language/ENG.png') }}" alt="English"
                            style="width:18px;height:auto;border-radius:3px;">
                        EN
                    </a>
                </div>
            </li>

            {{-- Hubungi Kami --}}
            <li>
                <a href="{{ url('/kontak-kami') }}" class="{{ Request::is('kontak-kami') ? 'active' : '' }}">
                    <i class="iconbase ti tabler-phone" ></i>
                    <span>{{ __('nav.contact') }}</span>
                </a>
            </li>

            {{-- CTA utama --}}
            <li>
                <a href="{{ route('pengajuan.create') }}" class="btn-cta-mobile">
                    <i class="iconbase ti tabler-clipboard-list" ></i>
                    <span>{{ __('cta.ajukan') }}</span>
                </a>
            </li>
        </ul>
    </div>
</div>
