{{-- Bar ajakan tetap di bawah layar, khusus ponsel. Disembunyikan di halaman form pengajuan. --}}
<div class="cta-mobile" role="region" aria-label="{{ __('cta.ajukan') }}">
    <a href="{{ route('pengajuan.create') }}" class="cta-btn cta-btn-kuning">
        <i class="iconbase ti tabler-clipboard-list" aria-hidden="true"></i>
        {{ __('cta.ajukan') }}
    </a>
    <a href="https://wa.me/{{ config('seo.business.whatsapp_wa') }}" target="_blank" rel="noopener"
        class="cta-mobile-wa" aria-label="{{ __('cta.whatsapp') }}">
        <i class="iconbase ti tabler-brand-whatsapp" aria-hidden="true"></i>
    </a>
</div>
