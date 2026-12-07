@extends('app')

@section('title', 'Pengajuan Terkirim | PT Dwi Damar Tirta')
@section('meta_robots', 'noindex, nofollow')

@push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700&display=swap" />
    <link rel="stylesheet" href="{{ \App\Support\Aset::url('assets/css/pengajuan.css') }}" />
@endpush

@section('content')
    <section class="pl-page">
        <div class="container">
            <div class="pl-sukses">
                <h1>Pengajuan Anda sudah kami terima</h1>

                @if ($pengajuan)
                    <p>
                        Terima kasih, {{ $pengajuan->nama_pic }}. Tim kami akan menghubungi
                        <strong>{{ $pengajuan->telepon }}</strong> di jam kerja (Senin–Jumat 08.00–17.00,
                        Sabtu 08.00–12.00 WIB). Sebutkan nomor pengajuan di bawah saat dihubungi.
                    </p>

                    <div class="pl-manifest">
                        <div class="pl-manifest-stripe" aria-hidden="true"></div>
                        <div class="pl-manifest-head">
                            <div>
                                <p class="pl-manifest-title">Pengajuan limbah</p>
                                <p class="pl-manifest-sub">Diterima {{ $pengajuan->created_at->translatedFormat('d F Y, H:i') }} WIB</p>
                            </div>
                            <div class="pl-manifest-no">
                                <span>No.</span>
                                <strong>{{ $pengajuan->kode }}</strong>
                            </div>
                        </div>

                        <dl class="pl-manifest-rows">
                            <div><dt>Penghasil</dt><dd>{{ $pengajuan->nama_perusahaan }}</dd></div>
                            <div><dt>Lokasi</dt><dd>{{ $pengajuan->alamat_penjemputan }}{{ $pengajuan->kawasan ? ', ' . $pengajuan->kawasan : '' }}</dd></div>
                            <div><dt>Status</dt><dd><span class="pl-stempel">Diterima</span></dd></div>
                        </dl>

                        <table class="pl-manifest-table">
                            <thead><tr><th>Jenis limbah</th><th>Perkiraan</th></tr></thead>
                            <tbody>
                                @foreach ($pengajuan->items as $item)
                                    <tr>
                                        <td>{{ $item->jenis_limbah }}{{ $item->kemasan_label ? ' (' . $item->kemasan_label . ')' : '' }}</td>
                                        <td>{{ rtrim(rtrim(number_format((float) $item->perkiraan_volume, 2, ',', '.'), '0'), ',') }} {{ $item->satuan_label }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @php
                        $pesanWa = "Halo Dwi Damar Tirta, saya baru mengirim pengajuan limbah nomor {$pengajuan->kode} atas nama {$pengajuan->nama_perusahaan}.";
                    @endphp
                    <div class="pl-sukses-aksi">
                        <a class="pl-btn pl-btn-wa" target="_blank" rel="noopener"
                            href="https://wa.me/{{ config('seo.business.whatsapp_wa') }}?text={{ rawurlencode($pesanWa) }}">
                            <i class="iconbase ti tabler-brand-whatsapp" aria-hidden="true"></i> Konfirmasi lewat WhatsApp
                        </a>
                        <a class="pl-btn pl-btn-ghost" href="{{ url('/') }}">Kembali ke beranda</a>
                    </div>
                @else
                    <p>Nomor pengajuan dikirim ke tim kami. Hubungi kami lewat WhatsApp jika butuh konfirmasi.</p>
                @endif
            </div>
        </div>
    </section>
@endsection
