@php
    $base = config('seo.base_url');
    $pages = config('seo.sitemap');
@endphp
{!! '<'.'?xml version="1.0" encoding="UTF-8"?'.'>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach ($pages as $page)
    <url>
        <loc>{{ $base . ($page['path'] === '/' ? '/' : $page['path']) }}</loc>
        <priority>{{ $page['priority'] }}</priority>
    </url>
@endforeach
</urlset>
