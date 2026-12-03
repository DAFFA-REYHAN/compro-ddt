<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePengajuanLimbahRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $upload = config('pengajuan.upload');

        return [
            // Data pemohon
            'nama_perusahaan'    => ['required', 'string', 'max:150'],
            'nama_pic'           => ['required', 'string', 'max:100'],
            'jabatan_pic'        => ['nullable', 'string', 'max:100'],
            'telepon'            => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s().]{8,30}$/'],
            'email'              => ['nullable', 'email', 'max:150'],

            // Lokasi & jadwal
            'alamat_penjemputan' => ['required', 'string', 'max:500'],
            'kawasan'            => ['nullable', 'string', 'max:100'],
            'tanggal_diinginkan' => ['nullable', 'date', 'after_or_equal:today'],
            'frekuensi'          => ['required', Rule::in(array_keys(config('pengajuan.frekuensi')))],

            // Daftar limbah (minimal 1 baris)
            'items'                    => ['required', 'array', 'min:1', 'max:20'],
            'items.*.jenis_limbah'     => ['required', 'string', Rule::in(config('pengajuan.jenis_limbah'))],
            'items.*.keterangan'       => ['nullable', 'string', 'max:150'],
            'items.*.perkiraan_volume' => ['required', 'numeric', 'gt:0', 'max:9999999'],
            'items.*.satuan'           => ['required', Rule::in(array_keys(config('pengajuan.satuan')))],
            'items.*.kemasan'          => ['nullable', Rule::in(array_keys(config('pengajuan.kemasan')))],

            // Lampiran
            'foto'   => ['nullable', 'array', 'max:' . $upload['max_files']],
            'foto.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:' . $upload['max_kb']],

            'catatan'   => ['nullable', 'string', 'max:2000'],
            'setuju'    => ['accepted'],

            // Honeypot anti-spam: harus kosong (field disembunyikan dari manusia)
            'website'   => ['prohibited'],
        ];
    }

    public function attributes(): array
    {
        return [
            'nama_perusahaan'          => 'nama perusahaan',
            'nama_pic'                 => 'nama PIC',
            'jabatan_pic'              => 'jabatan',
            'telepon'                  => 'nomor telepon/WhatsApp',
            'alamat_penjemputan'       => 'alamat penjemputan',
            'tanggal_diinginkan'       => 'tanggal penjemputan',
            'items'                    => 'daftar limbah',
            'items.*.jenis_limbah'     => 'jenis limbah',
            'items.*.perkiraan_volume' => 'perkiraan volume',
            'items.*.satuan'           => 'satuan',
            'items.*.kemasan'          => 'kemasan',
            'foto.*'                   => 'foto',
            'setuju'                   => 'persetujuan',
        ];
    }

    public function messages(): array
    {
        return [
            // Pesan umum (proyek belum punya lang/id/validation.php)
            'required'       => ':Attribute wajib diisi.',
            'email'          => ':Attribute harus berupa alamat email yang valid.',
            'numeric'        => ':Attribute harus berupa angka.',
            'gt'             => ':Attribute harus lebih dari :value.',
            'in'             => ':Attribute yang dipilih tidak valid.',
            'date'           => ':Attribute bukan tanggal yang valid.',
            'after_or_equal' => ':Attribute tidak boleh sebelum hari ini.',
            'image'          => ':Attribute harus berupa gambar.',
            'mimes'          => ':Attribute harus berformat :values.',
            'max.string'     => ':Attribute maksimal :max karakter.',
            'max.array'      => ':Attribute maksimal :max item.',
            'min.array'      => ':Attribute minimal :min item.',

            'telepon.regex'      => 'Nomor telepon/WhatsApp tidak valid.',
            'items.required'     => 'Tambahkan minimal satu jenis limbah.',
            'setuju.accepted'    => 'Centang persetujuan agar kami dapat menghubungi Anda.',
            'website.prohibited' => 'Pengajuan tidak dapat diproses.',
            'foto.*.max'         => 'Ukuran setiap foto maksimal ' . (config('pengajuan.upload.max_kb') / 1024) . ' MB.',
        ];
    }
}
