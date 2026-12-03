@extends('app')

@section('title', 'Pengajuan Terkirim | PT Dwi Damar Tirta')
@section('meta_robots', 'noindex, nofollow')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/layanan.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/pengajuan.css') }}" />
@endpush

@section('content')
    <section class="lyn-section">
        <div class="container text-center" style="max-width: 720px;">
            <div class="pl-sukses-icon"><i class="iconbase ti tabler-circle-check"></i></div>
            <h1 class="h2 fw-bold mt-3">Pengajuan berhasil dikirim</h1>

            @if ($pengajuan)
                <p class="lead mb-1">Nomor pengajuan Anda:</p>
                <p class="pl-kode">{{ $pengajuan->kode }}</p>
                <p class="text-body-secondary">
                    Terima kasih, {{ $pengajuan->nama_pic }}. Tim kami akan menghubungi
                    <strong>{{ $pengajuan->telepon }}</strong> di jam operasional
                    (Senin–Jumat 08.00–17.00, Sabtu 08.00–12.00 WIB). Simpan nomor di atas untuk memudahkan konfirmasi.
                </p>

                <div class="pl-card text-start mt-4">
                    <h2 class="h6 fw-bold mb-2">Ringkasan limbah</h2>
                    <ul class="lyn-check mb-0">
                        @foreach ($pengajuan->items as $item)
                            <li>{{ $item->ringkasan }}</li>
                        @endforeach
                    </ul>
                </div>

                @php
                    $pesanWa = "Halo Dwi Damar Tirta, saya baru mengirim pengajuan limbah dengan nomor {$pengajuan->kode} atas nama {$pengajuan->nama_perusahaan}.";
                @endphp
                <a class="btn btn-success btn-lg mt-4" target="_blank" rel="noopener"
                    href="https://wa.me/{{ config('seo.business.whatsapp_wa') }}?text={{ rawurlencode($pesanWa) }}">
                    <i class="iconbase ti tabler-brand-whatsapp me-1"></i> Konfirmasi via WhatsApp
                </a>
            @endif

            <p class="mt-4 mb-0"><a href="{{ url('/') }}">← Kembali ke beranda</a></p>
        </div>
    </section>
@endsection
