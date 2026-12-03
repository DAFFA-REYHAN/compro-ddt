<?php

namespace App\Actions;

use App\Models\PengajuanLimbah;
use App\Notifications\PengajuanLimbahBaru;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Menyimpan pengajuan limbah beserta item & fotonya, lalu mengirim notifikasi ke admin.
 * Dipisah dari controller supaya bisa dipakai ulang (mis. dari API atau sistem jadwal pengangkutan).
 */
class SimpanPengajuanLimbah
{
    /**
     * @param  array<string, mixed>  $data   data tervalidasi
     * @param  UploadedFile[]        $foto
     */
    public function handle(array $data, array $foto = [], ?string $ip = null): PengajuanLimbah
    {
        $paths = $this->simpanFoto($foto);

        try {
            $pengajuan = DB::transaction(function () use ($data, $paths, $ip) {
                $pengajuan = PengajuanLimbah::create([
                    ...Arr::except($data, ['items', 'foto', 'setuju', 'website']),
                    'foto'       => $paths ?: null,
                    'sumber'     => 'website',
                    'ip_address' => $ip,
                ]);

                $pengajuan->items()->createMany($data['items']);

                return $pengajuan;
            });
        } catch (Throwable $e) {
            // Jangan tinggalkan file yatim kalau penyimpanan ke database gagal.
            Storage::disk(config('pengajuan.upload.disk'))->delete($paths);
            throw $e;
        }

        $this->kirimNotifikasi($pengajuan);

        return $pengajuan;
    }

    /** @param UploadedFile[] $foto */
    private function simpanFoto(array $foto): array
    {
        $disk = config('pengajuan.upload.disk');
        $dir  = config('pengajuan.upload.directory') . '/' . now()->format('Y/m');

        return collect($foto)
            ->filter(fn ($file) => $file instanceof UploadedFile && $file->isValid())
            ->map(fn (UploadedFile $file) => $file->store($dir, $disk))
            ->filter()
            ->values()
            ->all();
    }

    private function kirimNotifikasi(PengajuanLimbah $pengajuan): void
    {
        $tujuan = config('pengajuan.notify_to');

        if (empty($tujuan)) {
            return;
        }

        // Email gagal tidak boleh membatalkan pengajuan yang sudah tersimpan.
        try {
            Notification::route('mail', $tujuan)->notify(new PengajuanLimbahBaru($pengajuan->load('items')));
        } catch (Throwable $e) {
            Log::error('Notifikasi pengajuan limbah gagal dikirim', [
                'kode'  => $pengajuan->kode,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
