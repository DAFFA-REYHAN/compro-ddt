{{-- FAQ accordion + FAQPage JSON-LD. Param: $faqs = [['q' => ..., 'a' => ...], ...], $faqId (opsional) --}}
@php
    $faqId = $faqId ?? 'faq';
    $faqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array_map(fn($f) => [
            '@type' => 'Question',
            'name' => $f['q'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
        ], $faqs),
    ];
@endphp
<div class="accordion lyn-faq" id="{{ $faqId }}">
    @foreach ($faqs as $i => $f)
        <div class="accordion-item">
            <h3 class="accordion-header" id="{{ $faqId }}-h{{ $i }}">
                <button class="accordion-button {{ $i === 0 ? '' : 'collapsed' }}" type="button"
                    data-bs-toggle="collapse" data-bs-target="#{{ $faqId }}-c{{ $i }}"
                    aria-expanded="{{ $i === 0 ? 'true' : 'false' }}" aria-controls="{{ $faqId }}-c{{ $i }}">
                    {{ $f['q'] }}
                </button>
            </h3>
            {{-- Jawaban tetap ada di HTML (hanya disembunyikan), jadi tetap terbaca Google --}}
            <div id="{{ $faqId }}-c{{ $i }}" class="accordion-collapse collapse {{ $i === 0 ? 'show' : '' }}"
                aria-labelledby="{{ $faqId }}-h{{ $i }}" data-bs-parent="#{{ $faqId }}">
                <div class="accordion-body">{{ $f['a'] }}</div>
            </div>
        </div>
    @endforeach
</div>
@if ($withSchema ?? true)
@push('head')
    <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush
@endif
