{{-- Breadcrumb + BreadcrumbList JSON-LD. Param: $crumbs = [['name' => ..., 'path' => ...], ...] --}}
@php
    $base = config('seo.base_url');
    $all = array_merge([['name' => 'Beranda', 'path' => '/']], $crumbs);
    $crumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => array_map(fn($c, $i) => [
            '@type' => 'ListItem',
            'position' => $i + 1,
            'name' => $c['name'],
            'item' => $base . ($c['path'] === '/' ? '/' : $c['path']),
        ], $all, array_keys($all)),
    ];
@endphp
<nav aria-label="breadcrumb" class="lyn-breadcrumb">
    <ol class="breadcrumb mb-0">
        @foreach ($all as $c)
            @if ($loop->last)
                <li class="breadcrumb-item active" aria-current="page">{{ $c['name'] }}</li>
            @else
                <li class="breadcrumb-item"><a href="{{ url($c['path']) }}">{{ $c['name'] }}</a></li>
            @endif
        @endforeach
    </ol>
</nav>
@push('head')
    <script type="application/ld+json">{!! json_encode($crumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush
