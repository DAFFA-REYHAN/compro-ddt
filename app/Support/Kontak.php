<?php

namespace App\Support;

use App\Models\Pengaturan;

/**
 * Data kontak kantor yang diatur dari admin (menu Pengaturan Kontak).
 * Kalau belum ada di database, dipakai nilai bawaan di bawah.
 *
 * Pemakaian di Blade:  @use('App\Support\Kontak')  lalu  {{ Kontak::alamat() }}
 */
class Kontak
{
    private static ?array $data = null;

    public static function bawaan(): array
    {
        return [
            'alamat'       => 'Jalan Baru, Kelurahan Kabil, Kecamatan Nongsa, Kota Batam, Provinsi Kepulauan Riau 29467',
            'alamat_en'    => null,
            'jalan'        => 'Jalan Baru, Kabil',
            'kecamatan'    => 'Nongsa',
            'kode_pos'     => '29467',
            'maps_url'     => 'https://maps.app.goo.gl/GNR8urk5f5d7ta9u8',
            'latitude'     => '1.0748580317235472',
            'longitude'    => '104.1292457228056',
            'telepon'      => '(0778) 2140021',
            'telepon_lain' => null,
            'email'        => ['admin@dwidamartirta.co.id'],
            'whatsapp'     => [
                ['nama' => 'Admin', 'keterangan' => 'Dwi Damar Tirta', 'nomor' => '+62 811-6933-777', 'pesan' => null],
                ['nama' => 'Daffa', 'keterangan' => 'Dwi Damar Tirta', 'nomor' => '+62 858-8183-9674', 'pesan' => null],
            ],
        ];
    }

    public static function data(): array
    {
        if (self::$data === null) {
            $tersimpan = array_filter(
                (array) Pengaturan::ambil('kontak', []),
                fn ($v) => $v !== null && $v !== '' && $v !== []
            );
            self::$data = array_replace(self::bawaan(), $tersimpan);
        }

        return self::$data;
    }

    public static function lupakan(): void
    {
        self::$data = null;
    }

    public static function alamat(): string
    {
        $d = self::data();

        return app()->getLocale() === 'en' && ! empty($d['alamat_en']) ? $d['alamat_en'] : $d['alamat'];
    }

    public static function mapsUrl(): string
    {
        return self::data()['maps_url'];
    }

    /** URL peta tertanam (iframe) dari koordinat kantor; tidak butuh API key. */
    public static function mapsEmbedUrl(): string
    {
        $d = self::data();

        return 'https://maps.google.com/maps?q=' . rawurlencode($d['latitude'] . ',' . $d['longitude'])
            . '&z=17&hl=' . (app()->getLocale() === 'en' ? 'en' : 'id') . '&output=embed';
    }

    public static function telepon(): string
    {
        return self::data()['telepon'];
    }

    /** Telepon utama + nomor lain (jika ada), dipisah koma. */
    public static function teleponLengkap(string $pemisah = ', '): string
    {
        return collect([self::telepon(), self::data()['telepon_lain']])->filter()->implode($pemisah);
    }

    /** @return string[] */
    public static function email(): array
    {
        return array_values(array_filter((array) self::data()['email']));
    }

    public static function emailUtama(): ?string
    {
        return self::email()[0] ?? null;
    }

    /** @return array<int, array{nama:?string, keterangan:?string, nomor:string, pesan:?string}> */
    public static function whatsapp(): array
    {
        return array_values(array_filter((array) self::data()['whatsapp'], fn ($w) => ! empty($w['nomor'])));
    }

    public static function whatsappUtama(): ?string
    {
        return self::whatsapp()[0]['nomor'] ?? null;
    }

    /** Link wa.me lengkap dengan pesan pembuka (jika ada). */
    public static function waLink(string $nomor, ?string $pesan = null): string
    {
        return 'https://wa.me/' . self::wa($nomor) . ($pesan ? '?text=' . rawurlencode($pesan) : '');
    }

    /** "+62 811-6933-777" / "0811..." → "628116933777" (format wa.me). */
    public static function wa(?string $nomor): string
    {
        $angka = preg_replace('/\D+/', '', (string) $nomor);

        return str_starts_with($angka, '0') ? '62' . substr($angka, 1) : $angka;
    }

    /** "(0778) 2140021" → "+627782140021" (untuk link tel:). */
    public static function tel(?string $nomor): string
    {
        return '+' . self::wa($nomor);
    }

    /** Format nomor untuk structured data, mis. "+62-778-2140021". */
    public static function telSeo(?string $nomor): string
    {
        $angka = self::wa($nomor);

        // 62 + kode area 3 digit (0778 → 778) + nomor
        return '+' . substr($angka, 0, 2) . '-' . substr($angka, 2, 3) . '-' . substr($angka, 5);
    }

    /**
     * Timpa config('seo.business') dengan data dari admin, supaya semua yang sudah
     * memakai config (JSON-LD, tombol CTA, form pengajuan) ikut berubah.
     */
    public static function terapkanKeConfig(): void
    {
        $d = self::data();
        $wa = self::whatsappUtama();

        config([
            'seo.business.phone'       => self::telSeo($d['telepon']),
            'seo.business.email'       => self::emailUtama() ?? config('seo.business.email'),
            'seo.business.street'      => $d['jalan'],
            'seo.business.district'    => $d['kecamatan'],
            'seo.business.postal_code' => $d['kode_pos'],
            'seo.business.maps_url'    => $d['maps_url'],
            'seo.business.latitude'    => (float) $d['latitude'],
            'seo.business.longitude'   => (float) $d['longitude'],
        ]);

        if ($wa) {
            config([
                'seo.business.whatsapp'    => $wa,
                'seo.business.whatsapp_wa' => self::wa($wa),
            ]);
        }
    }
}
