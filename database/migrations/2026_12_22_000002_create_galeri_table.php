<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('galeri', function (Blueprint $table) {
            $table->id();
            $table->string('file');                     // path relatif ke folder public/, mis. uploads/galeri/abc.jpg
            $table->string('kategori', 30)->index();    // pengangkutan, bongkar, penyimpanan, pengiriman, lainnya
            $table->string('judul');
            $table->string('judul_en')->nullable();
            $table->text('deskripsi')->nullable();
            $table->text('deskripsi_en')->nullable();
            $table->string('lokasi')->nullable();
            $table->string('lokasi_en')->nullable();
            $table->string('tahun', 10)->nullable();
            $table->unsignedInteger('urutan')->default(0)->index();
            $table->boolean('aktif')->default(true)->index();
            $table->timestamps();
        });

        // Isi galeri yang sebelumnya ditulis langsung di halaman
        $sekarang = now();
        $data = [
            ['assets/template/img/gallery/Pengangkutan-3.jpeg', 'pengangkutan',
                'Armada Pengangkut Limbah B3', 'Waste Transport Fleet',
                'Armada berizin untuk pengangkutan limbah B3 dari area produksi menuju fasilitas penyimpanan sementara sesuai ketentuan yang berlaku.',
                'Using our dedicated and licensed fleet to safely transport hazardous waste from customer locations to our facilities.',
                'Kawasan Industri Batam', 'Customer Location'],
            ['assets/template/img/gallery/bongkar-muat.png', 'bongkar',
                'Aktivitas Bongkar Muat di Area Gudang', 'Warehouse Loading Operations',
                'Kegiatan bongkar muat di area gudang terlindungi dengan penerapan prosedur K3 dan penggunaan peralatan yang memadai untuk meminimalkan risiko tumpahan dan kontaminasi.',
                'Careful loading and unloading activities in our warehouse to prevent any spills, following standard safety procedures.',
                'Gudang PT Dwi Damar Tirta', 'PT Dwi Damar Tirta Warehouse'],
            ['assets/template/img/gallery/penyimpanan-dan-labeling.png', 'penyimpanan',
                'Penyimpanan & Pelabelan Limbah B3', 'Temporary Storage & Sorting',
                'Penyimpanan sementara limbah B3 hingga maksimal 90 hari dengan pelabelan yang jelas, mencakup kode limbah, identitas, dan informasi bahaya pada setiap kemasan.',
                'Proper temporary storage where waste is sorted, packed, and clearly labeled according to environmental regulations.',
                'Gudang Penyimpanan Sementara', 'Temporary Storage Area'],
            ['assets/template/img/gallery/pengiriman.mp4', 'pengiriman',
                'Pengiriman ke Pengolah Limbah B3 Berizin', 'Delivery to Processing Partners',
                'Pengiriman akhir limbah B3 ke perusahaan pemanfaat/pengolah yang berizin resmi, dengan memastikan keterlacakan dan kepatuhan terhadap regulasi di setiap tahapan pengelolaan.',
                'Final delivery of collected waste to our licensed processing and recycling partners for safe disposal or reuse.',
                'Lokasi Perusahaan Rekanan', 'Partner Processing Plant'],
        ];

        foreach ($data as $i => [$file, $kategori, $judul, $judulEn, $desk, $deskEn, $lokasi, $lokasiEn]) {
            DB::table('galeri')->insert([
                'file' => $file, 'kategori' => $kategori,
                'judul' => $judul, 'judul_en' => $judulEn,
                'deskripsi' => $desk, 'deskripsi_en' => $deskEn,
                'lokasi' => $lokasi, 'lokasi_en' => $lokasiEn,
                'tahun' => '2025', 'urutan' => $i + 1, 'aktif' => true,
                'created_at' => $sekarang, 'updated_at' => $sekarang,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('galeri');
    }
};
