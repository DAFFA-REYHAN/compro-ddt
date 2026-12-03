{{--
    Tombol ganti bahasa di topbar panel admin (render hook USER_MENU_BEFORE).
    Pakai style inline + variabel warna Filament, karena kelas Tailwind kustom
    tidak ikut terkompilasi di CSS bawaan Filament (tanpa custom theme).
--}}
@php
    $aktif = app()->getLocale();
@endphp
<div role="group" aria-label="{{ __('admin.bahasa.label') }}"
    style="display:flex; border-radius:.5rem; overflow:hidden; font-size:.75rem; font-weight:600; line-height:1;
           box-shadow: 0 0 0 1px rgba(var(--gray-950), .1); margin-inline-end:.25rem;">
    @foreach (\App\Http\Middleware\SetAdminLocale::BAHASA as $kode)
        @if ($kode === $aktif)
            <span aria-current="true" title="{{ __('admin.bahasa.' . $kode) }}"
                style="padding:.45rem .65rem; background:rgb(var(--primary-600)); color:#fff;">{{ strtoupper($kode) }}</span>
        @else
            <a href="{{ route('admin.bahasa', $kode) }}" lang="{{ $kode }}" title="{{ __('admin.bahasa.' . $kode) }}"
                style="padding:.45rem .65rem; color:rgb(var(--gray-500)); text-decoration:none;"
                onmouseover="this.style.background='rgba(var(--gray-500), .1)'" onmouseout="this.style.background='transparent'">{{ strtoupper($kode) }}</a>
        @endif
    @endforeach
</div>
