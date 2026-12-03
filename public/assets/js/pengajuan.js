/**
 * Form pengajuan limbah (/pengajuan-limbah)
 *  - Form bertahap 4 langkah dengan validasi per langkah
 *  - Pilihan jenis limbah (chip) yang membuat baris limbah
 *  - Upload foto: tarik-lepas, preview, hapus satu per satu
 *  - Draf pengajuan (manifest) yang terisi otomatis
 * Tanpa JavaScript, form tetap bisa dipakai: semua langkah tampil berurutan.
 */
(function () {
    'use strict';

    const form = document.getElementById('formPengajuan');
    if (!form) return;

    const CFG = Object.assign({ maxFoto: 5, maxKb: 5120, satuan: {}, frekuensi: {} }, window.PL_CONFIG || {});
    const $ = (sel, root = document) => root.querySelector(sel);
    const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));

    form.classList.add('js');

    /* =================================================================
       Langkah
       ================================================================= */
    const panels = $$('[data-langkah]', form);
    const stepBtns = $$('[data-ke-langkah]', form);
    const btnKembali = $('#tombolKembali');
    const btnLanjut = $('#tombolLanjut');
    const btnKirim = $('#tombolKirim');
    const progress = $('#progressLangkah');
    const total = panels.length;
    let aktif = 1;
    let terjauh = 1;

    function tampilkanLangkah(no, { fokus = true } = {}) {
        aktif = Math.min(Math.max(no, 1), total);
        terjauh = Math.max(terjauh, aktif);

        panels.forEach((p) => p.classList.toggle('is-active', Number(p.dataset.langkah) === aktif));
        stepBtns.forEach((b) => {
            const n = Number(b.dataset.keLangkah);
            b.classList.toggle('is-active', n === aktif);
            b.classList.toggle('is-done', n < aktif || (n <= terjauh && n !== aktif));
            b.setAttribute('aria-current', n === aktif ? 'step' : 'false');
        });

        btnKembali.hidden = aktif === 1;
        btnLanjut.hidden = aktif === total;
        btnKirim.hidden = aktif !== total;
        progress.textContent = `Langkah ${aktif} dari ${total}`;

        if (fokus) {
            const judul = $(`[data-langkah="${aktif}"] h2`, form);
            judul?.setAttribute('tabindex', '-1');
            judul?.focus({ preventScroll: true });
            const top = form.getBoundingClientRect().top + window.scrollY - 100;
            if (window.scrollY > top) window.scrollTo({ top, behavior: 'smooth' });
        }
    }

    /** Validasi isian di satu langkah; tampilkan pesan bawaan browser untuk field pertama yang salah. */
    function langkahValid(no) {
        const panel = $(`[data-langkah="${no}"]`, form);

        if (no === 1 && $$('[data-item]', daftar).length === 0) {
            kosong.hidden = false;
            kosong.classList.add('pl-error');
            kosong.textContent = 'Pilih minimal satu jenis limbah di atas.';
            chips[0]?.focus();
            return false;
        }

        const fields = $$('input, select, textarea', panel).filter((el) => !el.closest('template'));
        const salah = fields.find((el) => !el.checkValidity());
        if (salah) {
            form.classList.add('was-validated');
            salah.reportValidity();
            salah.focus();
            return false;
        }
        return true;
    }

    btnLanjut.addEventListener('click', () => {
        if (langkahValid(aktif)) tampilkanLangkah(aktif + 1);
    });
    btnKembali.addEventListener('click', () => tampilkanLangkah(aktif - 1));
    stepBtns.forEach((b) =>
        b.addEventListener('click', () => {
            const tujuan = Number(b.dataset.keLangkah);
            // Mundur selalu boleh; maju hanya ke langkah yang sudah pernah dibuka dan langkah sebelumnya valid.
            if (tujuan < aktif) return tampilkanLangkah(tujuan);
            if (tujuan <= terjauh) {
                for (let n = aktif; n < tujuan; n++) {
                    if (!langkahValid(n)) return tampilkanLangkah(n);
                }
                tampilkanLangkah(tujuan);
            }
        })
    );

    // Enter di input teks jangan langsung mengirim form; lanjut ke langkah berikut.
    form.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && e.target.matches('input:not([type="checkbox"]):not([type="radio"])') && aktif < total) {
            e.preventDefault();
            btnLanjut.click();
        }
    });

    /* =================================================================
       Jenis limbah: chip <-> baris
       ================================================================= */
    const daftar = $('#daftarItem');
    const template = $('#templateItem');
    const kosong = $('#itemKosong');
    const chips = $$('.pl-chip', form);
    const MAKS_BARIS = 20;

    let indexBerikut = $$('[name^="items["]', daftar)
        .map((el) => parseInt(el.name.match(/^items\[(\d+)\]/)?.[1] ?? '-1', 10))
        .reduce((maks, n) => Math.max(maks, n + 1), 0);

    function barisUntuk(jenis) {
        return $$('[data-item]', daftar).find((row) => $('[data-field="jenis"]', row).value === jenis);
    }

    function tambahBaris(jenis = '') {
        if ($$('[data-item]', daftar).length >= MAKS_BARIS) return null;
        const html = template.innerHTML.replaceAll('__INDEX__', String(indexBerikut++));
        daftar.insertAdjacentHTML('beforeend', html);
        const row = daftar.lastElementChild;
        $('[data-field="jenis"]', row).value = jenis;
        row.classList.add('is-baru');
        return row;
    }

    function sinkronChip() {
        const dipilih = new Set($$('[data-field="jenis"]', daftar).map((s) => s.value));
        chips.forEach((c) => c.setAttribute('aria-pressed', String(dipilih.has(c.dataset.jenis))));
        const jumlah = $$('[data-item]', daftar).length;
        kosong.hidden = jumlah > 0;
        if (jumlah > 0) {
            kosong.classList.remove('pl-error');
            kosong.textContent = 'Belum ada limbah dipilih.';
        }
    }

    chips.forEach((chip) =>
        chip.addEventListener('click', () => {
            const jenis = chip.dataset.jenis;
            const ada = barisUntuk(jenis);
            if (ada) {
                ada.remove();
            } else {
                const row = tambahBaris(jenis);
                // Fokus ke volume hanya kalau pengguna memakai keyboard, supaya layar tidak meloncat di ponsel.
                if (row && chip.matches(':focus-visible')) $('[data-field="volume"]', row).focus();
            }
            sinkronChip();
            perbaruiManifest();
        })
    );

    daftar.addEventListener('click', (e) => {
        const tombol = e.target.closest('[data-hapus]');
        if (!tombol) return;
        tombol.closest('[data-item]').remove();
        sinkronChip();
        perbaruiManifest();
    });
    daftar.addEventListener('change', (e) => {
        if (e.target.matches('[data-field="jenis"]')) sinkronChip();
    });

    /* =================================================================
       Foto: tarik-lepas, preview, hapus
       ================================================================= */
    const inputFoto = $('#foto');
    const drop = $('#dropFoto');
    const preview = $('#previewFoto');
    const errorFoto = $('#errorFoto');
    let berkas = [];

    function tampilkanErrorFoto(pesan) {
        errorFoto.textContent = pesan;
        errorFoto.hidden = !pesan;
    }

    function sinkronInputFoto() {
        // Hanya browser yang mendukung DataTransfer yang bisa mengatur ulang daftar file.
        try {
            const dt = new DataTransfer();
            berkas.forEach((f) => dt.items.add(f));
            inputFoto.files = dt.files;
        } catch (_) { /* browser lama: biarkan pilihan terakhir */ }
    }

    function renderFoto() {
        preview.querySelectorAll('img').forEach((img) => URL.revokeObjectURL(img.src));
        preview.innerHTML = '';
        berkas.forEach((file, i) => {
            const li = document.createElement('li');
            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.alt = '';
            const nama = document.createElement('span');
            nama.textContent = file.name;
            const hapus = document.createElement('button');
            hapus.type = 'button';
            hapus.innerHTML = '&times;';
            hapus.setAttribute('aria-label', `Hapus foto ${file.name}`);
            hapus.addEventListener('click', () => {
                berkas.splice(i, 1);
                sinkronInputFoto();
                renderFoto();
            });
            li.append(img, nama, hapus);
            preview.appendChild(li);
        });
        perbaruiManifest();
    }

    function tambahFoto(daftarFile) {
        const pesan = [];
        for (const file of daftarFile) {
            if (!/^image\/(jpeg|png|webp)$/.test(file.type)) {
                pesan.push(`${file.name}: format harus JPG, PNG, atau WEBP.`);
            } else if (file.size > CFG.maxKb * 1024) {
                pesan.push(`${file.name}: lebih dari ${CFG.maxKb / 1024} MB.`);
            } else if (berkas.length >= CFG.maxFoto) {
                pesan.push(`Maksimal ${CFG.maxFoto} foto.`);
                break;
            } else if (!berkas.some((f) => f.name === file.name && f.size === file.size)) {
                berkas.push(file);
            }
        }
        tampilkanErrorFoto(pesan.join(' '));
        sinkronInputFoto();
        renderFoto();
    }

    inputFoto.addEventListener('change', () => tambahFoto(Array.from(inputFoto.files || [])));

    ['dragenter', 'dragover'].forEach((ev) =>
        drop.addEventListener(ev, (e) => {
            e.preventDefault();
            drop.classList.add('is-over');
        })
    );
    ['dragleave', 'drop'].forEach((ev) =>
        drop.addEventListener(ev, (e) => {
            e.preventDefault();
            drop.classList.remove('is-over');
        })
    );
    drop.addEventListener('drop', (e) => tambahFoto(Array.from(e.dataTransfer?.files || [])));

    /* =================================================================
       Draf pengajuan (manifest)
       ================================================================= */
    const val = (name) => (form.elements[name]?.value || '').trim();
    const manifestItem = $('#manifestItem');
    const ringkasJumlah = $('#ringkasJumlah');
    const formatTanggal = (iso) => {
        if (!iso) return '';
        const d = new Date(iso + 'T00:00:00');
        return isNaN(d) ? iso : d.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
    };
    const formatAngka = (v) => {
        const n = parseFloat(v);
        return isNaN(n) ? '' : n.toLocaleString('id-ID', { maximumFractionDigits: 2 });
    };

    function isiBaris(key, teks) {
        const dd = $(`[data-m="${key}"]`, form);
        if (!dd) return;
        dd.textContent = teks || dd.dataset.kosong || '';
        dd.classList.toggle('is-kosong', !teks);
    }

    function perbaruiManifest() {
        isiBaris('nama_perusahaan', val('nama_perusahaan'));
        isiBaris('pic', [val('nama_pic'), val('jabatan_pic') && `(${val('jabatan_pic')})`, val('telepon')].filter(Boolean).join(' '));
        isiBaris('lokasi', [val('alamat_penjemputan'), val('kawasan')].filter(Boolean).join(', '));

        const frek = form.querySelector('[name="frekuensi"]:checked')?.value;
        isiBaris('jadwal', [formatTanggal(val('tanggal_diinginkan')), CFG.frekuensi[frek]].filter(Boolean).join(', '));

        const rows = $$('[data-item]', daftar);
        manifestItem.innerHTML = '';
        if (!rows.length) {
            manifestItem.innerHTML = '<tr class="is-empty"><td colspan="2">Belum ada limbah dipilih</td></tr>';
        }
        rows.forEach((row) => {
            const jenis = $('[data-field="jenis"]', row).value || 'Jenis belum dipilih';
            const volume = formatAngka($('[data-field="volume"]', row).value);
            const satuan = CFG.satuan[$('[data-field="satuan"]', row).value] || '';
            const tr = document.createElement('tr');
            const td1 = document.createElement('td');
            const td2 = document.createElement('td');
            td1.textContent = jenis;
            td2.textContent = volume ? `${volume} ${satuan}`.trim() : '—';
            tr.append(td1, td2);
            manifestItem.appendChild(tr);
        });

        const fotoEl = $('[data-m="foto"]', form);
        if (fotoEl) fotoEl.textContent = `${berkas.length} foto`;
        ringkasJumlah.textContent = rows.length ? `(${rows.length} jenis limbah)` : '';
    }

    form.addEventListener('input', perbaruiManifest);
    form.addEventListener('change', perbaruiManifest);

    /* =================================================================
       Kirim
       ================================================================= */
    form.addEventListener('submit', (e) => {
        for (let n = 1; n <= total; n++) {
            if (!langkahValid(n)) {
                e.preventDefault();
                tampilkanLangkah(n);
                langkahValid(n); // tampilkan ulang pesan di langkah yang dibuka
                return;
            }
        }
        btnKirim.disabled = true;
        btnKirim.textContent = 'Mengirim…';
    });

    /* =================================================================
       Mulai
       ================================================================= */
    // Ringkasan dilipat di layar kecil supaya form langsung terlihat.
    if (window.matchMedia('(max-width: 991.98px)').matches) {
        $('.pl-manifest-wrap', form)?.removeAttribute('open');
    }

    sinkronChip();
    perbaruiManifest();

    const awal = Number(form.dataset.langkahAwal) || 1;
    terjauh = $('#ringkasanError') ? total : 1; // setelah validasi gagal, semua langkah boleh dibuka
    tampilkanLangkah(awal, { fokus: false });
    $('#ringkasanError')?.focus();
})();
