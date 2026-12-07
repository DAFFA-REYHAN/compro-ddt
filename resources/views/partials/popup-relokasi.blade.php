{{--
    Popup Pengumuman Relokasi Kantor — PT Dwi Damar Tirta
    Dipasang di: resources/views/home/home.blade.php (lewat @push('scripts'))
    Catatan: beranda memakai page-cache, jadi setelah deploy jalankan: php artisan page-cache:clear

    Perilaku:
    - Muncul otomatis ~0,6 detik setelah halaman dibuka.
    - Muncul sekali per sesi browser; kalau pengunjung centang "Jangan tampilkan lagi", tidak muncul lagi.
    - Berhenti tampil otomatis setelah tanggal $ddtPopupSampai (dicek di browser, aman walau halaman di-cache).
    - Tutup lewat tombol X, tombol "Mengerti", klik area gelap, atau tombol ESC.
--}}
@php
    $ddtPopupSampai = '2027-03-31'; // popup tidak tampil lagi setelah tanggal ini
    $ddtPopupVersi  = 'relokasi-2026-12';  // ganti nilai ini kalau ingin popup muncul ulang ke semua pengunjung
@endphp

<div id="ddt-popup" class="ddt-pop" role="dialog" aria-modal="true" aria-labelledby="ddt-pop-title" aria-hidden="true" data-versi="{{ $ddtPopupVersi }}" data-sampai="{{ $ddtPopupSampai }}">
    <div class="ddt-pop__backdrop" data-ddt-close></div>

    <div class="ddt-pop__box" tabindex="-1">
        <button type="button" class="ddt-pop__x" aria-label="Tutup pengumuman" data-ddt-close>
            <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        </button>

        <div class="ddt-pop__head">
            <div class="ddt-pop__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="28" height="28"><path d="M12 22s7-6.1 7-12a7 7 0 10-14 0c0 5.9 7 12 7 12z" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="10" r="2.6" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
            </div>
            <p class="ddt-pop__eyebrow">Pemberitahuan Resmi</p>
            <h2 id="ddt-pop-title" class="ddt-pop__title">Kami Pindah Kantor</h2>
            <span class="ddt-pop__badge">Efektif per 12 Desember 2026</span>
        </div>

        <div class="ddt-pop__body">
            <p class="ddt-pop__lead">
                Terima kasih atas kepercayaan dan kemitraan Bapak/Ibu selama ini. Untuk meningkatkan kualitas layanan,
                <strong>PT. Dwi Damar Tirta</strong> pindah kantor dan berganti nomor telepon.
            </p>

            <div class="ddt-pop__item">
                <div class="ddt-pop__label">Alamat Kantor</div>
                <div class="ddt-pop__old">
                    <span class="ddt-pop__tag ddt-pop__tag--old">Lama</span>
                    <span><s>Komplek Ruko Tembesi Center, A10 No. 01, Kibing, Batu Aji, Kota Batam, Kepulauan Riau 29442</s></span>
                </div>
                <div class="ddt-pop__new">
                    <span class="ddt-pop__tag ddt-pop__tag--new">Baru</span>
                    <span>Jalan Baru, Kelurahan Kabil, Kecamatan Nongsa, Kota Batam, Provinsi Kepulauan Riau</span>
                </div>
            </div>

            <div class="ddt-pop__item">
                <div class="ddt-pop__label">Nomor Telepon Kantor</div>
                <div class="ddt-pop__old">
                    <span class="ddt-pop__tag ddt-pop__tag--old">Lama</span>
                    <span><s>(0778) 3582877</s></span>
                </div>
                <div class="ddt-pop__new">
                    <span class="ddt-pop__tag ddt-pop__tag--new">Baru</span>
                    <span class="ddt-pop__phone">(0778) 2140021</span>
                </div>
            </div>

            <p class="ddt-pop__note">
                Alamat dan nomor lama tidak digunakan lagi mulai tanggal tersebut. Mohon perbarui data korespondensi kami
                untuk pengiriman dokumen, penawaran, dan penjadwalan pengangkutan. <strong>Layanan tetap berjalan seperti biasa.</strong>
            </p>
        </div>

        <div class="ddt-pop__actions">
            <a class="ddt-btn ddt-btn--ghost" href="tel:+627782140021">
                <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                Hubungi Kami
            </a>
            <a class="ddt-btn ddt-btn--ghost" href="https://www.google.com/maps/search/?api=1&query=Jalan+Baru+Kabil+Nongsa+Batam" target="_blank" rel="noopener">
                <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M9 4L3 6v14l6-2 6 2 6-2V4l-6 2-6-2zM9 4v14M15 6v14" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                Lihat Peta
            </a>
            <button type="button" class="ddt-btn ddt-btn--primary" data-ddt-close>Mengerti</button>
        </div>

        <label class="ddt-pop__dont">
            <input type="checkbox" id="ddt-pop-dont"> Jangan tampilkan lagi
        </label>
    </div>
</div>

<style>
    .ddt-pop{--g900:#003d99;--g700:#0066ff;--g500:#0f78ed;--g100:#f5f7ff;--amber:#ffd700;--ink:#0a1628;--mute:#64748b;
        position:fixed;inset:0;z-index:9999;display:flex;align-items:center;justify-content:center;padding:16px;
        visibility:hidden;opacity:0;transition:opacity .3s ease,visibility .3s;font-family:"Public Sans",-apple-system,"Segoe UI",sans-serif;}
    .ddt-pop.is-open{visibility:visible;opacity:1;}
    .ddt-pop__backdrop{position:absolute;inset:0;background:rgba(10,22,40,.62);backdrop-filter:blur(3px);}
    .ddt-pop__box{position:relative;width:100%;max-width:540px;max-height:calc(100vh - 32px);overflow-y:auto;
        background:#fff;border-radius:18px;box-shadow:0 24px 60px rgba(0,0,0,.28);
        transform:translateY(24px) scale(.97);transition:transform .35s cubic-bezier(.2,.8,.2,1);outline:none;}
    .ddt-pop.is-open .ddt-pop__box{transform:none;}
    .ddt-pop__x{position:absolute;top:12px;right:12px;width:36px;height:36px;border:0;border-radius:50%;cursor:pointer;
        background:rgba(255,255,255,.16);color:#fff;display:grid;place-items:center;transition:background .2s;}
    .ddt-pop__x:hover{background:rgba(255,255,255,.3);}
    .ddt-pop__head{background:linear-gradient(135deg,var(--g900),var(--g500));color:#fff;
        padding:28px 28px 24px;border-radius:18px 18px 0 0;text-align:center;}
    .ddt-pop__icon{width:56px;height:56px;margin:0 auto 12px;border-radius:50%;background:rgba(255,255,255,.14);
        display:grid;place-items:center;color:#fff;}
    .ddt-pop__eyebrow{margin:0;font-size:12px;letter-spacing:.14em;text-transform:uppercase;opacity:.8;}
    .ddt-pop__title{margin:4px 0 12px;font-size:26px;line-height:1.2;font-weight:700;color:#fff;}
    .ddt-pop__badge{display:inline-block;background:var(--amber);color:var(--g900);font-weight:700;font-size:13px;
        padding:6px 14px;border-radius:999px;}
    .ddt-pop__body{padding:22px 26px 6px;color:var(--ink);font-size:15px;line-height:1.6;}
    .ddt-pop__lead{margin:0 0 16px;}
    .ddt-pop__item{border:1px solid #e6e6e8;border-radius:12px;padding:12px 14px;margin-bottom:12px;}
    .ddt-pop__label{font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--g900);margin-bottom:8px;}
    .ddt-pop__old,.ddt-pop__new{display:flex;gap:10px;align-items:flex-start;}
    .ddt-pop__old{color:var(--mute);font-size:14px;margin-bottom:8px;}
    .ddt-pop__new{background:var(--g100);border-radius:8px;padding:8px 10px;font-weight:600;color:var(--g900);}
    .ddt-pop__phone{font-size:18px;letter-spacing:.02em;}
    .ddt-pop__tag{flex:none;font-size:11px;font-weight:700;padding:2px 8px;border-radius:6px;margin-top:2px;}
    .ddt-pop__tag--old{background:#dfdfe3;color:#2f3349;}
    .ddt-pop__tag--new{background:var(--g700);color:#fff;}
    .ddt-pop__note{margin:4px 0 0;font-size:13.5px;color:var(--mute);}
    .ddt-pop__actions{display:flex;flex-wrap:wrap;gap:10px;padding:18px 26px 8px;}
    .ddt-btn{flex:1 1 auto;display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:44px;
        padding:10px 16px;border-radius:8px;font-size:15px;font-weight:600;text-decoration:none;cursor:pointer;
        border:1.5px solid transparent;transition:background .2s,border-color .2s,color .2s;font-family:inherit;}
    .ddt-btn--ghost{background:#fff;border-color:rgba(0,102,255,.25);color:var(--g900);}
    .ddt-btn--ghost:hover{border-color:var(--g700);background:rgba(0,102,255,.08);}
    .ddt-btn--primary{background:linear-gradient(90deg,var(--g900),var(--g500));color:#fff;flex-basis:100%;}
    .ddt-btn--primary:hover{filter:brightness(1.1);}
    .ddt-pop__dont{display:flex;align-items:center;justify-content:center;gap:8px;padding:6px 26px 20px;
        font-size:13px;color:var(--mute);cursor:pointer;}
    .ddt-pop__dont input{width:16px;height:16px;accent-color:var(--g700);}
    @media (max-width:480px){
        .ddt-pop__head{padding:24px 20px 20px;}
        .ddt-pop__title{font-size:22px;}
        .ddt-pop__body{padding:18px 18px 4px;font-size:14.5px;}
        .ddt-pop__actions{padding:16px 18px 6px;}
    }
    @media (prefers-reduced-motion:reduce){.ddt-pop,.ddt-pop__box{transition:none;}}
    body.ddt-pop-lock{overflow:hidden;}
</style>

<script>
(function () {
    var pop = document.getElementById('ddt-popup');
    if (!pop) return;
    var key = 'ddt_popup_' + pop.dataset.versi;
    var store = function (s, k, v) { try { return v === undefined ? s.getItem(k) : s.setItem(k, v); } catch (e) { return null; } };

    if (new Date() > new Date(pop.dataset.sampai + 'T23:59:59+07:00')) { pop.remove(); return; }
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
