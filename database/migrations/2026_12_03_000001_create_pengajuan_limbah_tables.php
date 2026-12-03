<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_limbah', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique();            // PL-20261203-0001

            // Data pemohon
            $table->string('nama_perusahaan');
            $table->string('nama_pic');
            $table->string('jabatan_pic')->nullable();
            $table->string('telepon', 30);
            $table->string('email')->nullable();

            // Lokasi & jadwal
            $table->text('alamat_penjemputan');
            $table->string('kawasan')->nullable();            // mis. Batamindo, Kabil
            $table->date('tanggal_diinginkan')->nullable();
            $table->string('frekuensi', 20)->default('sekali');

            $table->text('catatan')->nullable();              // dari pemohon
            $table->json('foto')->nullable();                 // path file di disk privat

            // Tindak lanjut internal
            $table->string('status', 20)->default('baru')->index();
            $table->date('jadwal_jemput')->nullable();
            $table->text('catatan_internal')->nullable();
            $table->foreignId('ditangani_oleh')->nullable()->constrained('users')->nullOnDelete();

            // Jejak sumber pengajuan
            $table->string('sumber', 20)->default('website'); // website | telepon | wa | email
            $table->string('ip_address', 45)->nullable();

            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('pengajuan_limbah_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_limbah_id')->constrained('pengajuan_limbah')->cascadeOnDelete();
            $table->string('jenis_limbah');
            $table->string('keterangan')->nullable();         // mis. "oli bekas genset"
            $table->decimal('perkiraan_volume', 12, 2);
            $table->string('satuan', 20);
            $table->string('kemasan', 20)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_limbah_items');
        Schema::dropIfExists('pengajuan_limbah');
    }
};
