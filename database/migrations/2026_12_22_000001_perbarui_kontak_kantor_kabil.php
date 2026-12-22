<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Kantor pindah ke Kabil, Nongsa (efektif 12 Desember 2026).
 * Memperbarui data "Kontak Kantor" (menu admin) tanpa menghapus email yang sudah diatur,
 * dan memastikan WhatsApp Daffa ada di sebelah Admin.
 */
return new class extends Migration
{
    private const WA_ADMIN = ['nama' => 'Admin', 'keterangan' => 'Dwi Damar Tirta', 'nomor' => '+62 811-6933-777',
        'pesan' => 'Halo Admin Dwi Damar Tirta. Saya mendapatkan kontak dari website dwidamartirta.co.id.'];

    private const WA_DAFFA = ['nama' => 'Daffa', 'keterangan' => 'Dwi Damar Tirta', 'nomor' => '+62 858-8183-9674',
        'pesan' => 'Halo Daffa, PT Dwi Damar Tirta. Saya mendapatkan kontak dari website dwidamartirta.co.id.'];

    public function up(): void
    {
        $baris = DB::table('pengaturan')->where('kunci', 'kontak')->first();
        $kontak = $baris ? (json_decode($baris->nilai, true) ?: []) : [];

        $kontak = array_merge($kontak, [
            'alamat'       => 'Jalan Baru, Kelurahan Kabil, Kecamatan Nongsa, Kota Batam, Provinsi Kepulauan Riau 29467',
            'alamat_en'    => 'Jalan Baru, Kabil, Nongsa District, Batam City, Riau Islands 29467',
            'jalan'        => 'Jalan Baru, Kabil',
            'kecamatan'    => 'Nongsa',
            'kode_pos'     => '29467',
            'maps_url'     => 'https://maps.app.goo.gl/GNR8urk5f5d7ta9u8',
            'latitude'     => '1.0748580317235472',
            'longitude'    => '104.1292457228056',
            'telepon'      => '(0778) 2140021',
            'telepon_lain' => null,
        ]);

        // WhatsApp: Admin di depan, Daffa di sebelahnya; nomor lain yang sudah ada tetap disimpan
        $wa = array_values(array_filter((array) ($kontak['whatsapp'] ?? []), function ($w) {
            $angka = preg_replace('/\D+/', '', (string) ($w['nomor'] ?? ''));
            return $angka !== '' && ! in_array($angka, ['628116933777', '08116933777', '6285881839674', '085881839674'], true);
        }));
        $kontak['whatsapp'] = array_merge([self::WA_ADMIN, self::WA_DAFFA], $wa);

        if (empty($kontak['email'])) {
            $kontak['email'] = ['daffa@dwidamartirta.co.id', 'admin@dwidamartirta.co.id'];
        }

        DB::table('pengaturan')->updateOrInsert(
            ['kunci' => 'kontak'],
            ['nilai' => json_encode($kontak), 'updated_at' => now(), 'created_at' => $baris->created_at ?? now()]
        );

        // Data dibaca dari cache, jadi bersihkan supaya langsung tampil
        try {
            \App\Support\BersihkanCacheSitus::jalankan();
        } catch (\Throwable) {
        }
    }

    public function down(): void
    {
        // Data lama tidak dikembalikan; ubah lewat menu admin Website → Kontak Kantor bila perlu.
    }
};
