/**
 * Form pengajuan limbah: baris limbah dinamis, preview foto, cegah kirim ganda.
 */
(function () {
    'use strict';

    const form = document.getElementById('formPengajuan');
    if (!form) return;

    const daftar = document.getElementById('daftarItem');
    const template = document.getElementById('templateItem');
    const tombolTambah = document.getElementById('tambahItem');
    const MAKS_BARIS = 20;

    // Index berikutnya: selalu lebih besar dari index mana pun yang sudah ada,
    // supaya nama field tidak bentrok setelah baris dihapus.
    let indexBerikut = Array.from(daftar.querySelectorAll('[name^="items["]'))
        .map((el) => parseInt(el.name.match(/^items\[(\d+)\]/)?.[1] ?? '-1', 10))
        .reduce((maks, n) => Math.max(maks, n + 1), 0);

    function perbaruiTombolHapus() {
        const baris = daftar.querySelectorAll('[data-item]');
        baris.forEach((el) => {
            el.querySelector('[data-hapus]').disabled = baris.length === 1;
        });
        tombolTambah.disabled = baris.length >= MAKS_BARIS;
    }

    tombolTambah.addEventListener('click', () => {
        const html = template.innerHTML.replaceAll('__INDEX__', String(indexBerikut++));
        daftar.insertAdjacentHTML('beforeend', html);
        perbaruiTombolHapus();
        daftar.lastElementChild.querySelector('select')?.focus();
    });

    daftar.addEventListener('click', (e) => {
        const tombol = e.target.closest('[data-hapus]');
        if (!tombol) return;
        tombol.closest('[data-item]').remove();
        perbaruiTombolHapus();
    });

    perbaruiTombolHapus();

    // Preview foto + batas jumlah file
    const inputFoto = document.getElementById('foto');
    const preview = document.getElementById('previewFoto');
    const MAKS_FOTO = 5;

    inputFoto?.addEventListener('change', () => {
        preview.innerHTML = '';
        const files = Array.from(inputFoto.files || []);

        if (files.length > MAKS_FOTO) {
            alert('Maksimal ' + MAKS_FOTO + ' foto.');
            inputFoto.value = '';
            return;
        }

        files.forEach((file) => {
            if (!file.type.startsWith('image/')) return;
            const img = document.createElement('img');
            img.alt = file.name;
            img.src = URL.createObjectURL(file);
            img.onload = () => URL.revokeObjectURL(img.src);
            preview.appendChild(img);
        });
    });

    // Validasi bawaan browser + cegah klik kirim dua kali
    const tombolKirim = document.getElementById('tombolKirim');
    form.addEventListener('submit', (e) => {
        if (!form.checkValidity()) {
            e.preventDefault();
            form.classList.add('was-validated');
            form.querySelector(':invalid')?.focus();
            return;
        }
        tombolKirim.disabled = true;
        tombolKirim.innerHTML = 'Mengirim…';
    });
})();
