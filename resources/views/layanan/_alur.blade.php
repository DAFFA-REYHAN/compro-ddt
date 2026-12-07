{{--
    Alur cara kerja (stepper). Horizontal di desktop, vertikal di ponsel.
    Param:
      $judul     string
      $subjudul  string|null
      $langkah   array of ['ikon' => key, 'judul' => ..., 'teks' => ..., 'hasil' => ...|null]
      $ctaForm   bool (tampilkan tombol ke form pengajuan di bawah alur)
--}}
@php
    $ikon = [
        'form'     => '<path d="M9 4h6a1 1 0 011 1v1H8V5a1 1 0 011-1z"/><path d="M8 6H6a1 1 0 00-1 1v13a1 1 0 001 1h12a1 1 0 001-1V7a1 1 0 00-1-1h-2"/><path d="M9 12h6M9 16h4"/>',
        'cek'      => '<circle cx="11" cy="11" r="6"/><path d="M20 20l-4.2-4.2"/><path d="M8.5 11l1.8 1.8L13.5 9.5"/>',
        'dokumen'  => '<path d="M7 3h7l5 5v12a1 1 0 01-1 1H7a1 1 0 01-1-1V4a1 1 0 011-1z"/><path d="M14 3v5h5M9 13h6M9 17h6"/>',
        'kemasan'  => '<path d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z"/><path d="M4 7.5l8 4.5 8-4.5M12 12v9"/>',
        'truk'     => '<path d="M3 7h11v9H3z"/><path d="M14 10h4l3 3v3h-7"/><circle cx="7" cy="17.5" r="1.8"/><circle cx="17" cy="17.5" r="1.8"/>',
        'gudang'   => '<path d="M3 10l9-6 9 6v10H3V10z"/><path d="M8 20v-6h8v6M8 17h8"/>',
        'daurulang'=> '<path d="M7 19H4.5a1.5 1.5 0 01-1.3-2.25L5 13.5"/><path d="M11 5.5l1.2-2a1.5 1.5 0 012.6 0L17 7.5"/><path d="M20 13.5l1.8 3.25A1.5 1.5 0 0120.5 19H13"/><path d="M15.5 21l-2.5-2 2.5-2M3.5 9.5L5 13.5l3.8-1.3M19.3 5.4L17 7.5l-4-.8"/>',
        'jadwal'   => '<rect x="4" y="5" width="16" height="15" rx="1.5"/><path d="M4 9h16M8 3v4M16 3v4"/><path d="M9.5 14.5l1.8 1.8 3.5-3.5"/>',
        'centang'  => '<circle cx="12" cy="12" r="8.5"/><path d="M8.5 12.2l2.4 2.4 4.6-4.8"/>',
    ];
@endphp

<section class="lyn-section lyn-alur-wrap" aria-labelledby="alur-{{ \Illuminate\Support\Str::slug($judul) }}">
    <div class="container">
        <div class="lyn-alur-head">
            <span class="lyn-alur-eyebrow">Cara kerja</span>
            <h2 id="alur-{{ \Illuminate\Support\Str::slug($judul) }}">{{ $judul }}</h2>
            @if (! empty($subjudul))
                <p>{{ $subjudul }}</p>
            @endif
        </div>

        <ol class="lyn-alur" style="--jumlah: {{ count($langkah) }}">
            @foreach ($langkah as $i => $l)
                <li class="lyn-alur__item">
                    <div class="lyn-alur__penanda" aria-hidden="true">
                        <span class="lyn-alur__no">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="lyn-alur__kartu">
                        <svg class="lyn-alur__ikon" viewBox="0 0 24 24" aria-hidden="true">{!! $ikon[$l['ikon']] ?? $ikon['centang'] !!}</svg>
                        <h3>{{ $l['judul'] }}</h3>
                        <p>{{ $l['teks'] }}</p>
                        @if (! empty($l['hasil']))
                            <span class="lyn-alur__hasil">
                                <svg viewBox="0 0 24 24" aria-hidden="true">{!! $ikon['centang'] !!}</svg>
                                {{ $l['hasil'] }}
                            </span>
                        @endif
                    </div>
                </li>
            @endforeach
        </ol>

        @if (! empty($ctaForm))
            <div class="lyn-alur-cta">
                <span>Siap mulai dari langkah pertama?</span>
                <a href="{{ route('pengajuan.create') }}" class="lyn-alur-cta__btn">Isi Form Pengajuan</a>
                <span class="lyn-alur-cta__atau">atau</span>
                <a href="https://wa.me/{{ config('seo.business.whatsapp_wa') }}" target="_blank" rel="noopener" class="lyn-alur-cta__link">chat WhatsApp</a>
            </div>
        @endif
    </div>
</section>
