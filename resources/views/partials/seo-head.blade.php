@php
    $seo = config('seo');
    $biz = $seo['business'];
    $base = $seo['base_url'];
    $path = request()->path() === '/' ? '/' : '/' . ltrim(request()->path(), '/');
    $canonical = trim($__env->yieldContent('canonical')) ?: $base . ($path === '/' ? '/' : $path);
    // @section('x', '...') sudah di-escape Blade; decode dulu supaya tidak double-escape di {{ }}
    $title = html_entity_decode(trim($__env->yieldContent('title')), ENT_QUOTES) ?: 'PT Dwi Damar Tirta: Pengelolaan Limbah B3 Profesional di Batam';
    $description = html_entity_decode(trim($__env->yieldContent('meta_description')), ENT_QUOTES) ?: $biz['description'];
    $ogImage = trim($__env->yieldContent('og_image')) ?: $base . $biz['image'];

    $hours = array_map(fn($h) => [
        '@type' => 'OpeningHoursSpecification',
        'dayOfWeek' => $h['days'],
        'opens' => $h['opens'],
        'closes' => $h['closes'],
    ], $biz['hours']);

    $orgSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'LocalBusiness',
        '@id' => $base . '/#organization',
        'name' => $biz['name'],
        'alternateName' => $biz['alternate'],
        'description' => $biz['description'],
        'url' => $base . '/',
        'logo' => $base . str_replace(' ', '%20', $biz['logo']),
        'image' => $base . $biz['image'],
        'foundingDate' => $biz['founded'],
        'telephone' => $biz['phone'],
        'email' => $biz['email'],
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $biz['street'],
            'addressLocality' => $biz['locality'],
            'addressRegion' => $biz['region'],
            'postalCode' => $biz['postal_code'],
            'addressCountry' => $biz['country'],
        ],
        'geo' => [
            '@type' => 'GeoCoordinates',
            'latitude' => $biz['latitude'],
            'longitude' => $biz['longitude'],
        ],
        'hasMap' => $biz['maps_url'],
        'areaServed' => array_map(fn($a) => ['@type' => 'City', 'name' => $a], $biz['area_served']),
        'openingHoursSpecification' => $hours,
        'contactPoint' => [[
            '@type' => 'ContactPoint',
            'telephone' => $biz['whatsapp'],
            'contactType' => 'customer service',
            'areaServed' => 'ID',
            'availableLanguage' => ['Indonesian', 'English'],
        ]],
        'sameAs' => [$biz['instagram']],
        'knowsAbout' => ['Limbah B3', 'Pengangkutan limbah B3', 'Pengumpulan limbah B3', 'Tank cleaning', 'Pembersihan tangki kapal'],
    ];
@endphp
<link rel="canonical" href="{{ $canonical }}" />

{{-- Open Graph / sosial media --}}
<meta property="og:type" content="website" />
<meta property="og:site_name" content="{{ $biz['name'] }}" />
<meta property="og:locale" content="{{ app()->getLocale() === 'en' ? 'en_US' : 'id_ID' }}" />
<meta property="og:title" content="{{ $title }}" />
<meta property="og:description" content="{{ $description }}" />
<meta property="og:url" content="{{ $canonical }}" />
<meta property="og:image" content="{{ $ogImage }}" />
<meta name="twitter:card" content="summary_large_image" />

<script type="application/ld+json">{!! json_encode($orgSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
