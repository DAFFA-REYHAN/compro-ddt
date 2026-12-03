# Pengajuan Limbah + Panel Admin (Filament)

Form publik di `/pengajuan-limbah`, data masuk ke panel admin `/admin`.

## Setup pertama kali (lokal & server)

```bash
composer require filament/filament:"^3.3" -W
php artisan filament:assets          # salin CSS/JS Filament ke public/ -> commit hasilnya
php artisan migrate
php artisan make:filament-user       # pakai email @dwidamartirta.co.id (atau daftarkan di ADMIN_EMAILS)
php artisan optimize:clear
```

Tambahkan ke `.env`:

```
PENGAJUAN_NOTIFY_TO=admin@dwidamartirta.co.id   # penerima email notifikasi (boleh lebih dari satu, pisah koma)
ADMIN_EMAIL_DOMAIN=dwidamartirta.co.id          # domain yang boleh login /admin
ADMIN_EMAILS=                                   # email tambahan di luar domain
```

## Struktur file

```
app/
├── Actions/SimpanPengajuanLimbah.php          # simpan data + foto + kirim notifikasi
├── Enums/StatusPengajuan.php                  # Baru → Dihubungi → Penawaran → Dijadwalkan → Selesai / Dibatalkan
├── Filament/
│   ├── Resources/PengajuanLimbahResource.php  # form, tabel, detail (infolist), aksi ubah status
│   │   └── PengajuanLimbahResource/Pages/     # List (tab), Create (input manual), View, Edit
│   └── Widgets/PengajuanStatsOverview.php     # ringkasan di dashboard
├── Http/
│   ├── Controllers/PengajuanLimbahController.php
│   └── Requests/StorePengajuanLimbahRequest.php
├── Models/PengajuanLimbah.php, PengajuanLimbahItem.php
├── Notifications/PengajuanLimbahBaru.php      # email ke admin
└── Providers/Filament/AdminPanelProvider.php  # panel /admin
config/pengajuan.php                           # daftar jenis limbah, satuan, kemasan, upload, akses admin
database/migrations/2026_12_03_000001_create_pengajuan_limbah_tables.php
resources/views/pengajuan/                     # create, _item-row, terkirim
public/assets/{css,js}/pengajuan.*
```

## Catatan

- Foto disimpan **privat** di `storage/app/private/pengajuan-limbah`, hanya bisa dibuka dari panel admin
  (URL bertanda tangan). Tidak perlu `storage:link`.
- Route form sengaja di luar grup `page-cache` karena halamannya berisi token CSRF.
- Kirim form dibatasi 5 kali per 10 menit per IP, plus honeypot anti-bot.
- Email notifikasi dikirim langsung (tidak lewat queue) karena hosting tidak menjalankan queue worker.
  Kalau email gagal, pengajuan tetap tersimpan dan error dicatat di log.
- Mengubah pilihan jenis limbah/satuan/kemasan cukup di `config/pengajuan.php`.
