@extends('app')

@section('title', 'Ajukan Penjemputan Limbah B3 di Batam | PT Dwi Damar Tirta')
@section('meta_description', 'Isi form pengajuan penjemputan limbah B3 dan scrap industri di Batam. Tim PT Dwi Damar Tirta akan menghubungi Anda dengan penawaran dan jadwal penjemputan.')

@push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700&display=swap" />
    <link rel="stylesheet" href="{{ \App\Support\Aset::url('assets/css/pengajuan.css') }}" />
@endpush

@php
    // Langkah tempat error pertama berada, supaya form langsung membuka langkah itu setelah validasi gagal.
    $langkahField = [
        1 => ['items'],
        2 => ['alamat_penjemputan', 'kawasan', 'tanggal_diinginkan', 'frekuensi'],
        3 => ['nama_perusahaan', 'nama_pic', 'jabatan_pic', 'telepon', 'email'],
        4 => ['foto', 'catatan', 'setuju', 'website'],
    ];
    $langkahAwal = 1;
    if ($errors->any()) {
        $kunciError = $errors->keys();
        foreach ($langkahField as $langkah => $fields) {
            foreach ($kunciError as $kunci) {
                if (in_array(strtok($kunci, '.'), $fields, true)) {
                    $langkahAwal = $langkah;
                    break 2;
                }
            }
        }
    }

    // Baris limbah lama (setelah validasi gagal). Tanpa input lama, baris dibuat lewat pilihan jenis limbah.
    $items = old('items', []);
    $langkah = [1 => 'Jenis limbah', 2 => 'Lokasi & jadwal', 3 => 'Kontak', 4 => 'Foto & kirim'];
@endphp

@section('content')
    <section class="pl-page">
        <div class="container">
            @include('layanan._breadcrumb', ['crumbs' => [['name' => 'Ajukan Penjemputan Limbah', 'path' => '/pengajuan-limbah']]])

            <header class="pl-head">
                <h1>Ajukan penjemputan limbah</h1>
                <p>
                    Sekitar 3 menit. Setelah terkirim, tim kami menghubungi Anda di jam kerja dengan penawaran
                    dan jadwal penjemputan. Belum yakin jenis limbahnya? Pilih yang paling mendekati, kami bantu cek.
                </p>
            </header>

            <form method="POST" action="{{ route('pengajuan.store') }}" enctype="multipart/form-data"
                class="pl-form" id="formPengajuan" data-langkah-awal="{{ $langkahAwal }}" novalidate>
                @csrf

                {{-- Honeypot anti-spam --}}
                <div class="pl-hp" aria-hidden="true">
                    <label for="website">Website</label>
                    <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
                </div>

                {{-- Penunjuk langkah --}}
                <ol class="pl-stepper" aria-label="Langkah pengajuan">
                    @foreach ($langkah as $no => $judul)
                        <li>
                            <button type="button" class="pl-stepper-btn" data-ke-langkah="{{ $no }}">
                                <span class="pl-stepper-no">{{ $no }}</span>
                                <span class="pl-stepper-label">{{ $judul }}</span>
                            </button>
                        </li>
                    @endforeach
                </ol>

                <div class="pl-layout">
                    <div class="pl-main">

                        @if ($errors->any())
                            <div class="pl-alert" role="alert" tabindex="-1" id="ringkasanError">
                                <strong>Ada {{ $errors->count() }} isian yang perlu diperbaiki.</strong>
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- ============ 1. Jenis limbah ============ --}}
                        <section class="pl-panel" data-langkah="1" aria-labelledby="judul-1">
                            <h2 id="judul-1">Limbah apa yang akan diangkut?</h2>
                            <p class="pl-hint">Pilih satu atau lebih. Setiap pilihan menjadi satu baris yang bisa Anda isi volumenya.</p>

                            <div class="pl-chips" role="group" aria-label="Jenis limbah">
                                @foreach ($jenisLimbah as $jenis)
                                    <button type="button" class="pl-chip" data-jenis="{{ $jenis }}" aria-pressed="false">
                                        {{ $jenis }}
                                    </button>
                                @endforeach
                            </div>

                            <div id="daftarItem" class="pl-items" aria-live="polite">
                                @foreach ($items as $i => $item)
                                    @include('pengajuan._item-row', ['i' => $i, 'item' => $item])
                                @endforeach
                            </div>

                            <p class="pl-empty" id="itemKosong" @if (count($items)) hidden @endif>
                                Belum ada limbah dipilih.
                            </p>
                            @error('items') <p class="pl-error">{{ $message }}</p> @enderror

                            <template id="templateItem">
                                @include('pengajuan._item-row', ['i' => '__INDEX__', 'item' => []])
                            </template>

                            {{-- Tanpa JavaScript: satu baris kosong dengan pilihan jenis biasa --}}
                            <noscript>
                                @if (! count($items))
                                    @include('pengajuan._item-row', ['i' => 0, 'item' => []])
                                @endif
                            </noscript>
                        </section>

                        {{-- ============ 2. Lokasi & jadwal ============ --}}
                        <section class="pl-panel" data-langkah="2" aria-labelledby="judul-2">
                            <h2 id="judul-2">Di mana dan kapan dijemput?</h2>

                            <div class="pl-grid">
                                <div class="pl-field pl-span-2">
                                    <label for="alamat_penjemputan">Alamat penjemputan <em>wajib</em></label>
                                    <textarea id="alamat_penjemputan" name="alamat_penjemputan" rows="2" maxlength="500" required
                                        placeholder="Nama gedung/pabrik, jalan, nomor kavling"
                                        @class(['is-invalid' => $errors->has('alamat_penjemputan')])>{{ old('alamat_penjemputan') }}</textarea>
                                    @error('alamat_penjemputan') <p class="pl-error">{{ $message }}</p> @enderror
                                </div>

                                <div class="pl-field">
                                    <label for="kawasan">Kawasan industri</label>
                                    <input type="text" id="kawasan" name="kawasan" value="{{ old('kawasan') }}" maxlength="100"
                                        list="daftarKawasan" placeholder="Ketik atau pilih">
                                    <datalist id="daftarKawasan">
                                        <option value="Batamindo (Muka Kuning)">
                                        <option value="Kabil">
                                        <option value="Tanjung Uncang">
                                        <option value="Batu Ampar">
                                        <option value="Sekupang">
                                        <option value="Batu Aji">
                                    </datalist>
                                </div>

                                <div class="pl-field">
                                    <label for="tanggal_diinginkan">Tanggal yang diinginkan</label>
                                    <input type="date" id="tanggal_diinginkan" name="tanggal_diinginkan"
                                        value="{{ old('tanggal_diinginkan') }}" min="{{ now()->toDateString() }}"
                                        @class(['is-invalid' => $errors->has('tanggal_diinginkan')])>
                                    <p class="pl-note">Tanggal final dikonfirmasi tim kami.</p>
                                    @error('tanggal_diinginkan') <p class="pl-error">{{ $message }}</p> @enderror
                                </div>

                                <fieldset class="pl-field pl-span-2">
                                    <legend>Seberapa sering?</legend>
                                    <div class="pl-segmented">
                                        @foreach ($frekuensi as $value => $label)
                                            <label>
                                                <input type="radio" name="frekuensi" value="{{ $value }}"
                                                    @checked(old('frekuensi', 'sekali') === $value)>
                                                <span>{{ $label }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </fieldset>
                            </div>
                        </section>

                        {{-- ============ 3. Kontak ============ --}}
                        <section class="pl-panel" data-langkah="3" aria-labelledby="judul-3">
                            <h2 id="judul-3">Siapa yang kami hubungi?</h2>

                            <div class="pl-grid">
                                <div class="pl-field pl-span-2">
                                    <label for="nama_perusahaan">Nama perusahaan <em>wajib</em></label>
                                    <input type="text" id="nama_perusahaan" name="nama_perusahaan" value="{{ old('nama_perusahaan') }}"
                                        maxlength="150" required autocomplete="organization" placeholder="PT …"
                                        @class(['is-invalid' => $errors->has('nama_perusahaan')])>
                                    @error('nama_perusahaan') <p class="pl-error">{{ $message }}</p> @enderror
                                </div>
                                <div class="pl-field">
                                    <label for="nama_pic">Nama PIC <em>wajib</em></label>
                                    <input type="text" id="nama_pic" name="nama_pic" value="{{ old('nama_pic') }}"
                                        maxlength="100" required autocomplete="name"
                                        @class(['is-invalid' => $errors->has('nama_pic')])>
                                    @error('nama_pic') <p class="pl-error">{{ $message }}</p> @enderror
                                </div>
                                <div class="pl-field">
                                    <label for="jabatan_pic">Jabatan</label>
                                    <input type="text" id="jabatan_pic" name="jabatan_pic" value="{{ old('jabatan_pic') }}"
                                        maxlength="100" placeholder="mis. HSE Officer">
                                </div>
                                <div class="pl-field">
                                    <label for="telepon">No. WhatsApp / telepon <em>wajib</em></label>
                                    <input type="tel" id="telepon" name="telepon" value="{{ old('telepon') }}" maxlength="30"
                                        required autocomplete="tel" inputmode="tel" placeholder="0812 …"
                                        pattern="[0-9\s+.\-\(\)]{8,30}"
                                        @class(['is-invalid' => $errors->has('telepon')])>
                                    @error('telepon') <p class="pl-error">{{ $message }}</p> @enderror
                                </div>
                                <div class="pl-field">
                                    <label for="email">Email</label>
                                    <input type="email" id="email" name="email" value="{{ old('email') }}" maxlength="150"
                                        autocomplete="email" placeholder="untuk mengirim penawaran"
                                        @class(['is-invalid' => $errors->has('email')])>
                                    @error('email') <p class="pl-error">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </section>

                        {{-- ============ 4. Foto & kirim ============ --}}
                        <section class="pl-panel" data-langkah="4" aria-labelledby="judul-4">
                            <h2 id="judul-4">Foto dan catatan</h2>

                            <div class="pl-field">
                                <span class="pl-label">Foto limbah dan kemasan</span>
                                <label class="pl-drop" for="foto" id="dropFoto">
                                    <i class="iconbase ti tabler-camera-plus" aria-hidden="true"></i>
                                    <span><strong>Tarik foto ke sini</strong> atau klik untuk memilih</span>
                                    <small>
                                        Maks. {{ config('pengajuan.upload.max_files') }} foto,
                                        {{ config('pengajuan.upload.max_kb') / 1024 }} MB per foto (JPG, PNG, WEBP).
                                        Foto membuat penawaran lebih cepat dan akurat.
                                    </small>
                                </label>
                                <input type="file" id="foto" name="foto[]" accept="image/jpeg,image/png,image/webp" multiple
                                    class="pl-file-input">
                                @error('foto') <p class="pl-error">{{ $message }}</p> @enderror
                                @error('foto.*') <p class="pl-error">{{ $message }}</p> @enderror
                                <p class="pl-error" id="errorFoto" hidden></p>
                                <ul class="pl-thumbs" id="previewFoto" aria-label="Foto terpilih"></ul>
                            </div>

                            <div class="pl-field">
                                <label for="catatan">Catatan untuk tim kami</label>
                                <textarea id="catatan" name="catatan" rows="3" maxlength="2000"
                                    placeholder="Akses truk, jam bongkar muat, dokumen yang dibutuhkan, dll.">{{ old('catatan') }}</textarea>
                            </div>

                            <label class="pl-consent">
                                <input type="checkbox" name="setuju" value="1" id="setuju" @checked(old('setuju')) required>
                                <span>Saya setuju PT Dwi Damar Tirta menghubungi saya terkait pengajuan ini.</span>
                            </label>
                            @error('setuju') <p class="pl-error">{{ $message }}</p> @enderror
                        </section>

                        {{-- Navigasi langkah --}}
                        <div class="pl-nav">
                            <button type="button" class="pl-btn pl-btn-ghost" id="tombolKembali">Kembali</button>
                            <span class="pl-nav-progress" id="progressLangkah" aria-live="polite"></span>
                            <button type="button" class="pl-btn pl-btn-primary" id="tombolLanjut">Lanjut</button>
                            <button type="submit" class="pl-btn pl-btn-primary" id="tombolKirim">
                                <i class="iconbase ti tabler-send" aria-hidden="true"></i> Kirim pengajuan
                            </button>
                        </div>
                    </div>

                    {{-- Draf manifest: terisi otomatis dari isian form --}}
                    <aside class="pl-aside" aria-label="Ringkasan pengajuan">
                        <details class="pl-manifest-wrap" open>
                            <summary class="pl-manifest-toggle">
                                Ringkasan pengajuan <span id="ringkasJumlah"></span>
                            </summary>
                            <div class="pl-manifest" id="manifest">
                                <div class="pl-manifest-stripe" aria-hidden="true"></div>
                                <div class="pl-manifest-head">
                                    <div>
                                        <p class="pl-manifest-title">Draf pengajuan limbah</p>
                                        <p class="pl-manifest-sub">PT Dwi Damar Tirta, Batam</p>
                                    </div>
                                    <div class="pl-manifest-no">
                                        <span>No.</span>
                                        <strong>PL-{{ now()->format('Ymd') }}-····</strong>
                                    </div>
                                </div>

                                <dl class="pl-manifest-rows">
                                    <div><dt>Penghasil</dt><dd data-m="nama_perusahaan" data-kosong="—"></dd></div>
                                    <div><dt>PIC</dt><dd data-m="pic" data-kosong="—"></dd></div>
                                    <div><dt>Lokasi</dt><dd data-m="lokasi" data-kosong="—"></dd></div>
                                    <div><dt>Jadwal</dt><dd data-m="jadwal" data-kosong="—"></dd></div>
                                </dl>

                                <table class="pl-manifest-table">
                                    <thead><tr><th>Jenis limbah</th><th>Perkiraan</th></tr></thead>
                                    <tbody id="manifestItem">
                                        <tr class="is-empty"><td colspan="2">Belum ada limbah dipilih</td></tr>
                                    </tbody>
                                </table>

                                <p class="pl-manifest-foot">
                                    <span data-m="foto">0 foto</span>
                                    <span>Nomor final dibuat saat pengajuan terkirim</span>
                                </p>
                            </div>
                        </details>

                        <p class="pl-aside-help">
                            Perlu cepat?
                            <a href="https://wa.me/{{ config('seo.business.whatsapp_wa') }}" target="_blank" rel="noopener">
                                WhatsApp {{ config('seo.business.whatsapp') }}</a>
                        </p>
                    </aside>
                </div>
            </form>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        window.PL_CONFIG = {
            maxFoto: {{ (int) config('pengajuan.upload.max_files') }},
            maxKb: {{ (int) config('pengajuan.upload.max_kb') }},
            satuan: @json(config('pengajuan.satuan')),
            frekuensi: @json(config('pengajuan.frekuensi')),
        };
    </script>
    <script src="{{ \App\Support\Aset::url('assets/js/pengajuan.js') }}" defer></script>
@endpush
