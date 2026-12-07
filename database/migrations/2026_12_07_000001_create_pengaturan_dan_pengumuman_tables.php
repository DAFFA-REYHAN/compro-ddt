<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Pengaturan situs (key-value). Saat ini dipakai untuk data kontak kantor.
        Schema::create('pengaturan', function (Blueprint $table) {
            $table->id();
            $table->string('kunci', 50)->unique();
            $table->json('nilai')->nullable();
            $table->timestamps();
        });

        // Pengumuman yang tampil sebagai popup di beranda
        Schema::create('pengumuman', function (Blueprint $table) {
            $table->id();
            $table->string('label')->nullable();          // judul surat, mis. "Pemberitahuan Resmi"
            $table->string('nomor_surat')->nullable();
            $table->date('tanggal_surat')->nullable();
            $table->string('judul');                      // perihal
            $table->string('badge')->nullable();          // mis. "Efektif per 12 Desember 2026"
            $table->text('penerima')->nullable();         // Kepada Yth. ...
            $table->text('pembuka')->nullable();
            $table->json('perubahan')->nullable();    // [{label, lama, baru}]
            $table->text('catatan')->nullable();
            $table->string('penanda_tangan')->nullable(); // default: PT. DWI DAMAR TIRTA
            $table->json('tombol')->nullable();           // [{label, url, ikon}]
            $table->date('tampil_mulai')->nullable();
            $table->date('tampil_sampai')->nullable();
            $table->boolean('aktif')->default(true)->index();
            $table->timestamps();
        });

        $sekarang = now();

        DB::table('pengaturan')->insert([
            'kunci'      => 'kontak',
            'nilai'      => json_encode([
                'alamat'        => 'Jl. Letjend Suprapto No.1, Kibing, Kec. Batu Aji, Kota Batam, Kepulauan Riau 29424',
                'alamat_en'     => 'Jl. Letjend Suprapto No.1, Kibing, Batu Aji District, Batam City, Riau Islands 29424',
                'jalan'         => 'Jl. Letjend Suprapto No.1, Kibing',
                'kecamatan'     => 'Batu Aji',
                'kode_pos'      => '29424',
                'maps_url'      => 'https://maps.app.goo.gl/YLhTuDD5Hrnnr9km9',
                'telepon'       => '(0778) 3582877',
                'telepon_lain'  => '7355372',
                'email'         => ['daffa@dwidamartirta.co.id', 'admin@dwidamartirta.co.id'],
                'whatsapp'      => [
                    ['nama' => 'Admin', 'keterangan' => 'Dwi Damar Tirta', 'nomor' => '+62 811-6933-777',
                     'pesan' => 'Halo Admin Dwi Damar Tirta. Saya mendapatkan kontak dari website dwidamartirta.co.id.'],
                    ['nama' => 'Daffa', 'keterangan' => 'Dwi Damar Tirta', 'nomor' => '+62 858-8183-9674',
                     'pesan' => 'Halo Daffa, PT Dwi Damar Tirta. Saya mendapatkan kontak dari website dwidamartirta.co.id.'],
                ],
            ]),
            'created_at' => $sekarang,
            'updated_at' => $sekarang,
        ]);

        DB::table('pengumuman')->insert([
            'label'          => 'Pemberitahuan Resmi',
            'nomor_surat'    => null,
            'tanggal_surat'  => '2026-12-07',
            'judul'          => 'Relokasi Kantor dan Perubahan Nomor Telepon',
            'badge'          => 'Efektif per 12 Desember 2026',
            'penerima'       => "Bapak/Ibu Mitra Kerja, Klien, dan Relasi\nPT. Dwi Damar Tirta\ndi tempat",
            'pembuka'        => 'Dengan apresiasi atas kepercayaan dan kemitraan Bapak/Ibu selama ini, serta sebagai langkah strategis dalam meningkatkan kualitas layanan dan efektivitas operasional, kami sampaikan bahwa efektif per tanggal **12 Desember 2026**, PT. Dwi Damar Tirta melakukan relokasi kantor dan perubahan nomor telepon sebagai berikut:',
            'perubahan'      => json_encode([
                ['label' => 'Alamat Kantor',
                 'lama'  => 'Komplek Ruko Tembesi Center, A10 No. 01, Kibing, Batu Aji, Kota Batam, Kepulauan Riau 29442',
                 'baru'  => 'Jalan Baru, Kelurahan Kabil, Kecamatan Nongsa, Kota Batam, Provinsi Kepulauan Riau'],
                ['label' => 'Nomor Telepon Kantor',
                 'lama'  => '(0778) 3582877',
                 'baru'  => '(0778) 2140021'],
            ]),
            'catatan'        => "Alamat dan nomor telepon lama tidak lagi digunakan sejak tanggal tersebut. Mohon Bapak/Ibu berkenan memperbarui data korespondensi kami untuk keperluan pengiriman dokumen, surat-menyurat, penawaran, penjadwalan pengangkutan, maupun koordinasi lainnya. Perubahan ini tidak memengaruhi layanan, dan kami tetap berkomitmen melayani dengan sebaik-baiknya.\n\nDemikian pemberitahuan ini kami sampaikan. Atas perhatian dan kerja samanya, kami ucapkan terima kasih.",
            'penanda_tangan' => 'PT. DWI DAMAR TIRTA',
            'tombol'         => json_encode([
                ['label' => 'Hubungi Kami', 'url' => 'tel:+627782140021', 'ikon' => 'telepon'],
                ['label' => 'Lihat Peta', 'url' => 'https://www.google.com/maps/search/?api=1&query=Jalan+Baru+Kabil+Nongsa+Batam', 'ikon' => 'peta'],
            ]),
            'tampil_mulai'   => null,
            'tampil_sampai'  => '2027-03-31',
            'aktif'          => true,
            'created_at'     => $sekarang,
            'updated_at'     => $sekarang,
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('pengumuman');
        Schema::dropIfExists('pengaturan');
    }
};
