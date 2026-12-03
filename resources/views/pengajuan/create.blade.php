@extends('app')

@section('title', 'Ajukan Penjemputan Limbah B3 di Batam | PT Dwi Damar Tirta')
@section('meta_description', 'Isi form pengajuan penjemputan limbah B3 dan scrap industri di Batam. Tim PT Dwi Damar Tirta akan menghubungi Anda dengan penawaran dan jadwal penjemputan.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/layanan.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/pengajuan.css') }}" />
@endpush

@php
    // Baris limbah: pakai input lama kalau validasi gagal, kalau tidak mulai dengan satu baris kosong.
    $items = old('items', [['jenis_limbah' => '', 'keterangan' => '', 'perkiraan_volume' => '', 'satuan' => '', 'kemasan' => '']]);
@endphp

@section('content')
    <section class="lyn-hero">
        <div class="container">
            @include('layanan._breadcrumb', ['crumbs' => [['name' => 'Ajukan Penjemputan Limbah', 'path' => '/pengajuan-limbah']]])
            <h1>Ajukan Penjemputan Limbah</h1>
            <p class="lead text-body-secondary mt-3 mb-0" style="max-width: 760px;">
                Isi data di bawah ini. Tim kami akan menghubungi Anda di jam operasional untuk konfirmasi,
                penawaran, dan jadwal penjemputan. Kolom bertanda <span class="text-danger">*</span> wajib diisi.
            </p>
        </div>
    </section>

    <section class="lyn-section pt-4">
        <div class="container" style="max-width: 920px;">

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <strong>Periksa kembali isian Anda:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('pengajuan.store') }}" enctype="multipart/form-data"
                class="pl-form" id="formPengajuan" novalidate>
                @csrf

                {{-- Honeypot anti-spam: disembunyikan dari pengunjung --}}
                <div class="pl-hp" aria-hidden="true">
                    <label for="website">Website</label>
                    <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
                </div>

                {{-- 1. Data perusahaan --}}
                <fieldset class="pl-card">
                    <legend><span class="pl-step">1</span> Data perusahaan</legend>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="nama_perusahaan">Nama perusahaan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama_perusahaan') is-invalid @enderror"
                                id="nama_perusahaan" name="nama_perusahaan" value="{{ old('nama_perusahaan') }}"
                                maxlength="150" required autocomplete="organization">
                            @error('nama_perusahaan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="nama_pic">Nama PIC <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama_pic') is-invalid @enderror"
                                id="nama_pic" name="nama_pic" value="{{ old('nama_pic') }}" maxlength="100" required
                                autocomplete="name">
                            @error('nama_pic') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="jabatan_pic">Jabatan</label>
                            <input type="text" class="form-control" id="jabatan_pic" name="jabatan_pic"
                                value="{{ old('jabatan_pic') }}" maxlength="100" placeholder="mis. HSE Officer">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="telepon">No. telepon / WhatsApp <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control @error('telepon') is-invalid @enderror"
                                id="telepon" name="telepon" value="{{ old('telepon') }}" maxlength="30" required
                                placeholder="08xx-xxxx-xxxx" autocomplete="tel" inputmode="tel">
                            @error('telepon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="email">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                id="email" name="email" value="{{ old('email') }}" maxlength="150" autocomplete="email">
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </fieldset>

                {{-- 2. Lokasi & jadwal --}}
                <fieldset class="pl-card">
                    <legend><span class="pl-step">2</span> Lokasi &amp; jadwal penjemputan</legend>
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label" for="alamat_penjemputan">Alamat penjemputan <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('alamat_penjemputan') is-invalid @enderror"
                                id="alamat_penjemputan" name="alamat_penjemputan" rows="2" maxlength="500"
                                required>{{ old('alamat_penjemputan') }}</textarea>
                            @error('alamat_penjemputan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="kawasan">Kawasan industri</label>
                            <input type="text" class="form-control" id="kawasan" name="kawasan"
                                value="{{ old('kawasan') }}" maxlength="100" placeholder="mis. Batamindo, Kabil"
                                list="daftarKawasan">
                            <datalist id="daftarKawasan">
                                <option value="Batamindo (Muka Kuning)">
                                <option value="Kabil">
                                <option value="Tanjung Uncang">
                                <option value="Batu Ampar">
                                <option value="Sekupang">
                                <option value="Batu Aji">
                            </datalist>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="tanggal_diinginkan">Tanggal penjemputan yang diinginkan</label>
                            <input type="date" class="form-control @error('tanggal_diinginkan') is-invalid @enderror"
                                id="tanggal_diinginkan" name="tanggal_diinginkan" value="{{ old('tanggal_diinginkan') }}"
                                min="{{ now()->toDateString() }}">
                            @error('tanggal_diinginkan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="form-text">Tanggal final akan dikonfirmasi oleh tim kami.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="frekuensi">Frekuensi <span class="text-danger">*</span></label>
                            <select class="form-select" id="frekuensi" name="frekuensi" required>
                                @foreach ($frekuensi as $value => $label)
                                    <option value="{{ $value }}" @selected(old('frekuensi', 'sekali') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </fieldset>

                {{-- 3. Daftar limbah (baris dinamis) --}}
                <fieldset class="pl-card">
                    <legend><span class="pl-step">3</span> Limbah yang akan diangkut</legend>
                    @error('items') <div class="alert alert-danger py-2">{{ $message }}</div> @enderror

                    <div id="daftarItem">
                        @foreach ($items as $i => $item)
                            @include('pengajuan._item-row', ['i' => $i, 'item' => $item])
                        @endforeach
                    </div>

                    <button type="button" class="btn btn-outline-primary btn-sm" id="tambahItem">
                        <i class="iconbase ti tabler-plus me-1"></i> Tambah jenis limbah
                    </button>

                    {{-- Template baris baru (diklon oleh JavaScript) --}}
                    <template id="templateItem">
                        @include('pengajuan._item-row', ['i' => '__INDEX__', 'item' => []])
                    </template>
                </fieldset>

                {{-- 4. Foto & catatan --}}
                <fieldset class="pl-card">
                    <legend><span class="pl-step">4</span> Foto &amp; catatan</legend>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label" for="foto">Foto limbah dan kemasan</label>
                            <input type="file" class="form-control @error('foto') is-invalid @enderror @error('foto.*') is-invalid @enderror"
                                id="foto" name="foto[]" accept="image/jpeg,image/png,image/webp" multiple>
                            <div class="form-text">
                                Maksimal {{ config('pengajuan.upload.max_files') }} foto, masing-masing
                                {{ config('pengajuan.upload.max_kb') / 1024 }} MB (JPG, PNG, WEBP). Foto membantu kami
                                memberi penawaran lebih cepat.
                            </div>
                            @error('foto') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            @error('foto.*') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            <div class="pl-preview" id="previewFoto"></div>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="catatan">Catatan tambahan</label>
                            <textarea class="form-control" id="catatan" name="catatan" rows="3" maxlength="2000"
                                placeholder="mis. akses truk, jam bongkar muat, kebutuhan dokumen">{{ old('catatan') }}</textarea>
                        </div>
                    </div>
                </fieldset>

                <div class="form-check mb-4">
                    <input class="form-check-input @error('setuju') is-invalid @enderror" type="checkbox" value="1"
                        id="setuju" name="setuju" @checked(old('setuju')) required>
                    <label class="form-check-label" for="setuju">
                        Saya setuju data ini digunakan PT Dwi Damar Tirta untuk menghubungi saya terkait pengajuan ini.
                    </label>
                    @error('setuju') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <button type="submit" class="btn btn-primary btn-lg" id="tombolKirim">
                        <i class="iconbase ti tabler-send me-1"></i> Kirim Pengajuan
                    </button>
                    <span class="text-muted small">
                        Butuh cepat? WhatsApp
                        <a href="https://wa.me/{{ config('seo.business.whatsapp_wa') }}" target="_blank" rel="noopener">
                            {{ config('seo.business.whatsapp') }}</a>
                    </span>
                </div>
            </form>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/pengajuan.js') }}" defer></script>
@endpush
