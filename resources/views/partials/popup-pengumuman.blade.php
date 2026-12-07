{{--
    Popup pemberitahuan resmi di beranda, tampil seperti surat berkop.
    Isinya diatur dari admin: menu Website → Pengumuman Popup.
    Dipasang di resources/views/home/home.blade.php (lewat @push('scripts')).

    Perilaku:
    - Muncul ~0,6 detik setelah halaman dibuka, sekali per sesi browser.
    - Pengunjung bisa centang "Jangan tampilkan lagi"; setiap kali pengumuman diedit, popup muncul lagi.
    - Tanggal mulai/selesai dicek di browser, jadi tetap benar walaupun beranda di-cache.
    - Tutup lewat tombol X, tombol "Saya Mengerti", klik area gelap, atau tombol ESC.
--}}
@use('App\Models\Pengumuman')
@php
    $pengumuman = Pengumuman::untukPopup();
    $logo = asset('assets/template/img/logo/logo dwi damar tirta.webp');
    $logo = str_replace(' ', '%20', $logo);
    $ikonSvg = [
        'telepon'  => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>',
        'peta'     => '<path d="M9 4L3 6v14l6-2 6 2 6-2V4l-6 2-6-2zM9 4v14M15 6v14" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>',
        'whatsapp' => '<path d="M4 20l1.3-4A8 8 0 1112 20a8 8 0 01-4-1.1L4 20z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M9 9.5c0 2.5 2 4.5 4.5 5l1-1.5 2 1" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>',
        'email'    => '<rect x="3" y="5" width="18" height="14" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M3 7l9 6 9-6" fill="none" stroke="currentColor" stroke-width="1.8"/>',
        'tautan'   => '<path d="M10 14a4 4 0 005.7 0l3-3a4 4 0 00-5.7-5.7l-1 1M14 10a4 4 0 00-5.7 0l-3 3a4 4 0 005.7 5.7l1-1" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>',
    ];
@endphp

@if ($pengumuman)
<div id="ddt-popup" class="ddt-pop" role="dialog" aria-modal="true" aria-labelledby="ddt-pop-title" aria-hidden="true"
    data-versi="{{ $pengumuman->versi() }}"
    data-mulai="{{ $pengumuman->tampil_mulai?->format('Y-m-d') }}"
    data-sampai="{{ $pengumuman->tampil_sampai?->format('Y-m-d') }}">
    <div class="ddt-pop__backdrop" data-ddt-close></div>

    <div class="ddt-pop__box" tabindex="-1">
        <button type="button" class="ddt-pop__x" aria-label="Tutup pemberitahuan" data-ddt-close>
            <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        </button>

        <div class="ddt-pop__scroll">
            <article class="ddt-surat">
                {{-- Kop surat --}}
                <header class="ddt-kop">
                    <img src="{{ $logo }}" alt="Logo PT Dwi Damar Tirta" class="ddt-kop__logo" width="64" height="64">
                    <div class="ddt-kop__teks">
                        <div class="ddt-kop__nama">PT. DWI DAMAR TIRTA</div>
                        <div class="ddt-kop__tagline">Pengumpul &amp; Pengangkut Limbah B3 Berizin · Batam, Kepulauan Riau</div>
                        <div class="ddt-kop__web">www.dwidamartirta.co.id</div>
                    </div>
                </header>
                <div class="ddt-kop__garis" aria-hidden="true"></div>

                {{-- Judul & nomor --}}
                <div class="ddt-judul">
                    <h2 id="ddt-pop-title">{{ $pengumuman->label ?: 'Pemberitahuan Resmi' }}</h2>
                    @if ($pengumuman->nomor_surat)
                        <div class="ddt-judul__nomor">Nomor: {{ $pengumuman->nomor_surat }}</div>
                    @endif
                </div>

                @if ($pengumuman->badge)
                    <div class="ddt-cap" aria-label="{{ $pengumuman->badge }}" @if (! $pengumuman->nomor_surat) style="--cap-top:206px" @endif>
                        <span>{{ $pengumuman->badge }}</span>
                    </div>
                @endif

                {{-- Perihal & tanggal --}}
                <table class="ddt-meta" role="presentation">
                    <tr>
                        <td>Perihal</td><td>:</td>
                        <td><strong>{{ $pengumuman->judul }}</strong></td>
                    </tr>
                    @if ($pengumuman->tanggal_surat)
                        <tr>
                            <td>Tanggal</td><td>:</td>
                            <td>Batam, {{ $pengumuman->tanggal_surat->locale('id')->translatedFormat('j F Y') }}</td>
                        </tr>
                    @endif
                </table>

                {{-- Penerima --}}
                @if ($pengumuman->penerima)
                    <div class="ddt-penerima">
                        <div>Kepada Yth.</div>
                        <div class="ddt-penerima__isi">{!! nl2br(e($pengumuman->penerima)) !!}</div>
                    </div>
                @endif

                <div class="ddt-isi">
                    <p>Dengan hormat,</p>
                    {!! Pengumuman::paragraf($pengumuman->pembuka) !!}
                </div>

                {{-- Daftar perubahan --}}
                @if (! empty($pengumuman->perubahan))
                    <div class="ddt-ubah">
                        @foreach ($pengumuman->perubahan as $i => $item)
                            <div class="ddt-ubah__item">
                                <div class="ddt-ubah__judul">
                                    <span class="ddt-ubah__no">{{ $i + 1 }}</span>
                                    {{ $item['label'] ?? '' }}
                                </div>
                                <div class="ddt-ubah__baris">
                                    @if (! empty($item['lama']))
                                        <div class="ddt-ubah__kol ddt-ubah__kol--lama">
                                            <span class="ddt-ubah__tag">Lama</span>
                                            <span class="ddt-ubah__nilai">{{ $item['lama'] }}</span>
                                        </div>
                                    @endif
                                    <div class="ddt-ubah__kol ddt-ubah__kol--baru">
                                        <span class="ddt-ubah__tag">Baru</span>
                                        <span class="ddt-ubah__nilai">{{ $item['baru'] ?? '' }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if ($pengumuman->catatan)
                    <div class="ddt-isi">{!! Pengumuman::paragraf($pengumuman->catatan) !!}</div>
                @endif

                {{-- Penutup --}}
                <footer class="ddt-ttd">
                    <div class="ddt-ttd__blok">
                        <div>Hormat kami,</div>
                        <svg class="ddt-segel" viewBox="0 0 120 120" aria-hidden="true">
                            <defs><path id="ddt-segel-lingkar" d="M60 60m-44 0a44 44 0 1 1 88 0a44 44 0 1 1-88 0"/></defs>
                            <circle cx="60" cy="60" r="56" fill="none" stroke="currentColor" stroke-width="2.5"/>
                            <circle cx="60" cy="60" r="34" fill="none" stroke="currentColor" stroke-width="1.2"/>
                            <text font-size="10.5" font-weight="700" letter-spacing="2.2" fill="currentColor">
                                <textPath href="#ddt-segel-lingkar" startOffset="0">PT. DWI DAMAR TIRTA ★ BATAM ★</textPath>
                            </text>
                            <image href="{{ $logo }}" x="36" y="36" width="48" height="48"/>
                        </svg>
                        <div class="ddt-ttd__nama">{{ $pengumuman->penanda_tangan ?: 'PT. DWI DAMAR TIRTA' }}</div>
                    </div>
                </footer>
            </article>
        </div>

        {{-- Aksi --}}
        <div class="ddt-pop__aksi">
            <label class="ddt-pop__dont">
                <input type="checkbox" id="ddt-pop-dont"> Jangan tampilkan lagi
            </label>
            <div class="ddt-pop__tombol">
                @foreach ($pengumuman->tombol ?? [] as $tombol)
                    @php $luar = str_starts_with($tombol['url'] ?? '', 'http'); @endphp
                    <a class="ddt-btn ddt-btn--ghost" href="{{ $tombol['url'] ?? '#' }}" @if ($luar) target="_blank" rel="noopener" @endif>
                        <svg viewBox="0 0 24 24" width="17" height="17" aria-hidden="true">{!! $ikonSvg[$tombol['ikon'] ?? 'tautan'] ?? $ikonSvg['tautan'] !!}</svg>
                        {{ $tombol['label'] ?? '' }}
                    </a>
                @endforeach
                <button type="button" class="ddt-btn ddt-btn--primary" data-ddt-close>Saya Mengerti</button>
            </div>
        </div>
    </div>
</div>

<style>
    .ddt-pop{--navy:#003d99;--navy-dk:#0a1f4d;--biru:#0f78ed;--emas:#c9a227;--emas-lt:#f3e7bd;--ink:#1b2333;--mute:#5b6577;--kertas:#fffdf8;--garis:#e7e2d4;
        position:fixed;inset:0;z-index:9999;display:flex;align-items:center;justify-content:center;padding:16px;
        visibility:hidden;opacity:0;transition:opacity .3s ease,visibility .3s;
        font-family:"Public Sans",-apple-system,"Segoe UI",sans-serif;color:var(--ink);}
    .ddt-pop.is-open{visibility:visible;opacity:1;}
    .ddt-pop__backdrop{position:absolute;inset:0;background:rgba(8,18,40,.66);backdrop-filter:blur(3px);}
    .ddt-pop__box{position:relative;width:100%;max-width:680px;max-height:calc(100vh - 32px);display:flex;flex-direction:column;
        background:var(--kertas);border-radius:6px;box-shadow:0 30px 70px rgba(0,0,0,.35);overflow:hidden;
        border-top:6px solid var(--navy);transform:translateY(22px) scale(.98);transition:transform .35s cubic-bezier(.2,.8,.2,1);outline:none;}
    .ddt-pop.is-open .ddt-pop__box{transform:none;}
    .ddt-pop__x{position:absolute;top:10px;right:10px;z-index:2;width:34px;height:34px;border:1px solid var(--garis);border-radius:50%;
        background:#fff;color:var(--mute);cursor:pointer;display:grid;place-items:center;transition:color .2s,border-color .2s;}
    .ddt-pop__x:hover{color:var(--navy);border-color:var(--navy);}
    .ddt-pop__scroll{overflow-y:auto;overscroll-behavior:contain;}

    .ddt-surat{position:relative;padding:28px 40px 22px;font-size:14.5px;line-height:1.7;}
    .ddt-kop{display:flex;align-items:center;gap:16px;padding-right:30px;}
    .ddt-kop__logo{width:64px;height:64px;object-fit:contain;flex:none;}
    .ddt-kop__nama{font-family:Georgia,"Times New Roman",serif;font-size:23px;font-weight:700;letter-spacing:.06em;color:var(--navy-dk);line-height:1.2;}
    .ddt-kop__tagline{font-size:12.5px;color:var(--mute);margin-top:2px;}
    .ddt-kop__web{font-size:12.5px;color:var(--navy);font-weight:600;}
    .ddt-kop__garis{margin:14px 0 0;height:5px;border-top:3px solid var(--navy-dk);border-bottom:1px solid var(--emas);}

    .ddt-judul{text-align:center;margin:22px 0 14px;}
    .ddt-judul h2{margin:0;font-family:Georgia,"Times New Roman",serif;font-size:20px;font-weight:700;letter-spacing:.2em;
        text-transform:uppercase;color:var(--navy-dk);text-decoration:underline;text-decoration-color:var(--emas);text-underline-offset:6px;text-decoration-thickness:2px;}
    .ddt-judul__nomor{margin-top:6px;font-size:13px;color:var(--mute);}

    .ddt-cap{position:absolute;top:var(--cap-top,232px);right:34px;transform:rotate(-8deg);pointer-events:none;}
    .ddt-cap span{display:block;max-width:150px;padding:7px 12px;border:2.5px double #b42318;border-radius:6px;
        color:#b42318;font-size:11.5px;font-weight:800;letter-spacing:.06em;text-transform:uppercase;text-align:center;line-height:1.3;
        background:rgba(255,255,255,.55);opacity:.9;}

    .ddt-meta{border-collapse:collapse;margin:0 0 14px;font-size:14px;}
    .ddt-cap + .ddt-meta{width:calc(100% - 170px);}
    .ddt-meta td{padding:1px 0;vertical-align:top;}
    .ddt-meta td:nth-child(1){width:74px;color:var(--mute);}
    .ddt-meta td:nth-child(2){width:14px;color:var(--mute);}
    .ddt-penerima{margin-bottom:14px;}
    .ddt-penerima__isi{font-weight:600;}
    .ddt-isi p{margin:0 0 10px;text-align:justify;}
    .ddt-isi strong{color:var(--navy-dk);}

    .ddt-ubah{margin:4px 0 16px;border:1px solid var(--garis);border-radius:6px;background:#fff;}
    .ddt-ubah__item{padding:12px 16px;}
    .ddt-ubah__item + .ddt-ubah__item{border-top:1px solid var(--garis);}
    .ddt-ubah__judul{display:flex;align-items:center;gap:8px;font-weight:700;color:var(--navy-dk);font-size:13.5px;
        text-transform:uppercase;letter-spacing:.05em;margin-bottom:8px;}
    .ddt-ubah__no{display:grid;place-items:center;width:22px;height:22px;border-radius:50%;background:var(--navy);color:#fff;font-size:12px;}
    .ddt-ubah__baris{display:grid;grid-template-columns:1fr 1fr;gap:10px;}
    .ddt-ubah__kol{display:flex;flex-direction:column;gap:3px;padding:8px 10px;border-radius:5px;}
    .ddt-ubah__kol--lama{background:#f6f5f1;color:var(--mute);}
    .ddt-ubah__kol--lama .ddt-ubah__nilai{text-decoration:line-through;text-decoration-color:rgba(91,101,119,.6);}
    .ddt-ubah__kol--baru{background:#eef4ff;border-left:3px solid var(--navy);color:var(--navy-dk);font-weight:600;}
    .ddt-ubah__tag{font-size:10.5px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;opacity:.75;}
    .ddt-ubah__nilai{font-size:14px;line-height:1.5;}

    .ddt-ttd{display:flex;justify-content:flex-end;margin-top:6px;}
    .ddt-ttd__blok{text-align:center;min-width:200px;}
    .ddt-segel{display:block;width:92px;height:92px;margin:6px auto 4px;color:var(--navy);opacity:.85;transform:rotate(-6deg);}
    .ddt-ttd__nama{font-weight:800;letter-spacing:.06em;color:var(--navy-dk);border-top:1px solid var(--ink);padding-top:4px;}

    .ddt-pop__aksi{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;
        padding:14px 24px;border-top:1px solid var(--garis);background:#fff;}
    .ddt-pop__tombol{display:flex;gap:8px;flex-wrap:wrap;margin-left:auto;}
    .ddt-btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;min-height:42px;padding:9px 16px;border-radius:6px;
        font-size:14px;font-weight:600;text-decoration:none;cursor:pointer;border:1.5px solid transparent;font-family:inherit;transition:background .2s,border-color .2s,filter .2s;}
    .ddt-btn--ghost{background:#fff;border-color:#cdd6e6;color:var(--navy);}
    .ddt-btn--ghost:hover{border-color:var(--navy);background:#f3f7ff;}
    .ddt-btn--primary{background:var(--navy);color:#fff;}
    .ddt-btn--primary:hover{background:var(--navy-dk);}
    .ddt-pop__dont{display:flex;align-items:center;gap:8px;font-size:13px;color:var(--mute);cursor:pointer;}
    .ddt-pop__dont input{width:16px;height:16px;accent-color:var(--navy);}

    @media (max-width:600px){
        .ddt-pop{padding:0;align-items:flex-end;}
        .ddt-pop__box{max-height:94vh;border-radius:14px 14px 0 0;}
        .ddt-surat{padding:22px 18px 16px;font-size:14px;}
        .ddt-kop{gap:12px;}
        .ddt-kop__logo{width:48px;height:48px;}
        .ddt-kop__nama{font-size:17px;}
        .ddt-kop__tagline{font-size:11.5px;}
        .ddt-judul h2{font-size:16px;letter-spacing:.14em;}
        .ddt-cap{position:static;transform:none;display:flex;justify-content:center;margin:-4px 0 14px;}
        .ddt-cap + .ddt-meta{width:auto;}
        .ddt-cap span{max-width:none;transform:rotate(-2deg);}
        .ddt-ubah__baris{grid-template-columns:1fr;}
        .ddt-isi p{text-align:left;}
        .ddt-ttd{justify-content:center;}
        .ddt-pop__aksi{padding:12px 16px;}
        .ddt-pop__tombol{width:100%;}
        .ddt-pop__tombol .ddt-btn{flex:1 1 auto;}
        .ddt-btn--primary{flex-basis:100% !important;order:-1;}
        .ddt-pop__dont{order:2;width:100%;justify-content:center;}
    }
    @media (prefers-reduced-motion:reduce){.ddt-pop,.ddt-pop__box{transition:none;}}
    body.ddt-pop-lock{overflow:hidden;}
</style>

<script>
(function () {
    var pop = document.getElementById('ddt-popup');
    if (!pop) return;

    // Tanggal dicek di browser karena beranda di-cache (page-cache)
    var kini = new Date();
    if (pop.dataset.mulai && kini < new Date(pop.dataset.mulai + 'T00:00:00+07:00')) { pop.remove(); return; }
    if (pop.dataset.sampai && kini > new Date(pop.dataset.sampai + 'T23:59:59+07:00')) { pop.remove(); return; }

    var key = 'ddt_popup_' + pop.dataset.versi;
    var store = function (s, k, v) { try { return v === undefined ? s.getItem(k) : s.setItem(k, v); } catch (e) { return null; } };
    if (store(localStorage, key) === 'hide' || store(sessionStorage, key) === 'seen') return;

    var box = pop.querySelector('.ddt-pop__box');
    var dont = document.getElementById('ddt-pop-dont');
    var lastFocus = null;

    function open() {
        lastFocus = document.activeElement;
        pop.classList.add('is-open');
        pop.setAttribute('aria-hidden', 'false');
        document.body.classList.add('ddt-pop-lock');
        box.focus();
        store(sessionStorage, key, 'seen');
    }
    function close() {
        if (dont && dont.checked) store(localStorage, key, 'hide');
        pop.classList.remove('is-open');
        pop.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('ddt-pop-lock');
        if (lastFocus && lastFocus.focus) lastFocus.focus();
    }

    pop.querySelectorAll('[data-ddt-close]').forEach(function (el) { el.addEventListener('click', close); });
    document.addEventListener('keydown', function (e) {
        if (!pop.classList.contains('is-open')) return;
        if (e.key === 'Escape') close();
        if (e.key === 'Tab') { // jaga fokus tetap di dalam popup
            var f = box.querySelectorAll('a[href],button,input');
            var first = f[0], last = f[f.length - 1];
            if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
            else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
        }
    });

    window.addEventListener('load', function () { setTimeout(open, 600); });
})();
</script>
@endif
