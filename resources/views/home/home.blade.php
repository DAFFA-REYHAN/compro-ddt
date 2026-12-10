@extends('app')

@section('title', 'Pengelolaan Limbah B3 Profesional di Batam | PT Dwi Damar Tirta')
@section('meta_description', 'PT Dwi Damar Tirta (DDT): pengumpul dan transporter limbah B3 berizin KLHK di Batam sejak 2009. Penjemputan oli bekas, sludge, spent garnet, scrap, serta tank cleaning kapal.')

@section('content')
    @include('home._hero')
    @include('home._service')
    @include('home._about_us')
    @include('home._client')
    @include('home._grup')
    @include('home._contact_us')
@endsection

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="stylesheet" href="{{ \App\Support\Aset::url('assets/css/home.css') }}"/>
@endpush

@push('scripts')
    <script src="https://unpkg.com/aos@next/dist/aos.js" defer></script>
    <script src="{{ \App\Support\Aset::url('assets/js/home.js') }}" defer></script>
@endpush

{{-- Popup pengumuman (diatur dari admin: Website → Pengumuman Popup) --}}
@push('scripts')
    @include('partials.popup-pengumuman')
@endpush
