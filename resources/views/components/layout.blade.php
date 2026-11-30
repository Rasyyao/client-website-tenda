@props([
    'title' => null,
    'description' => null,
    'pageSlug' => null,
    'image' => null,
    'imageAlt' => null,
    'type' => 'website',
    'breadcrumbs' => [],
    'schema' => [],
    'noindex' => false,
])

@php
    $legalName = (string) $site->setting('site.legal_name', 'Pratama Jaya Tenda');
    $defaultSuffix = (string) $site->setting('site.default_title_suffix', 'Sewa Tenda, Konser & Perlengkapan Event');
    $resolvedTitle = $title ?? ($pageSlug !== null ? $site->metaTitle($pageSlug) : null);
    $fullTitle = $resolvedTitle
        ? (str_contains($resolvedTitle, $legalName) ? $resolvedTitle : $resolvedTitle.' — '.$legalName)
        : $legalName.' — '.$defaultSuffix;
    $resolvedDescription = $description
        ?? ($pageSlug !== null ? $site->metaDescription($pageSlug) : null)
        ?? (string) $site->setting('site.meta_description', (string) $site->setting('site.tagline', ''));
    $resolvedDescription = \Illuminate\Support\Str::limit(trim((string) preg_replace('/\s+/', ' ', $resolvedDescription)), 300, '…');

    $absoluteUrl = static fn (?string $path): ?string => $path === null || $path === '' ? null : url($path);
    $canonicalUrl = url()->current();
    $shareImage = $absoluteUrl($site->image($image))
        ?? $absoluteUrl($site->image($site->setting('site.og_image')))
        ?? $absoluteUrl($site->image($site->content('home', 'hero.background_image')));

    $structuredData = app(\App\Services\StructuredData::class);
    $schemaNodes = [$structuredData->business($shareImage)];
    if (request()->routeIs('home')) {
        $schemaNodes[] = $structuredData->website();
    }
    if ($breadcrumbs !== []) {
        $schemaNodes[] = $structuredData->breadcrumbs([$site->content('global', 'nav.home_label', 'Beranda') => route('home'), ...$breadcrumbs]);
    }
    $schemaNodes = [...$schemaNodes, ...$schema];
@endphp

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $fullTitle }}</title>
        <meta name="description" content="{{ $resolvedDescription }}">
        <meta name="robots" content="{{ $noindex ? 'noindex, follow' : 'index, follow, max-image-preview:large, max-snippet:-1' }}">
        <link rel="canonical" href="{{ $canonicalUrl }}">
        <meta name="theme-color" content="#111214">

        <meta property="og:type" content="{{ $type }}">
        <meta property="og:site_name" content="{{ $legalName }}">
        <meta property="og:locale" content="id_ID">
        <meta property="og:title" content="{{ $fullTitle }}">
        <meta property="og:description" content="{{ $resolvedDescription }}">
        <meta property="og:url" content="{{ $canonicalUrl }}">
        @if ($shareImage)
            <meta property="og:image" content="{{ $shareImage }}">
            <meta property="og:image:alt" content="{{ $imageAlt ?: $fullTitle }}">
        @endif
        <meta name="twitter:card" content="{{ $shareImage ? 'summary_large_image' : 'summary' }}">
        <meta name="twitter:title" content="{{ $fullTitle }}">
        <meta name="twitter:description" content="{{ $resolvedDescription }}">
        @if ($shareImage)
            <meta name="twitter:image" content="{{ $shareImage }}">
        @endif

        @if (filled($site->setting('site.google_site_verification')))
            <meta name="google-site-verification" content="{{ $site->setting('site.google_site_verification') }}">
        @endif
        @if (filled($site->setting('site.bing_site_verification')))
            <meta name="msvalidate.01" content="{{ $site->setting('site.bing_site_verification') }}">
        @endif

        <script type="application/ld+json">{!! $structuredData->toJson($schemaNodes) !!}</script>

        <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 36 36'%3E%3Crect width='36' height='36' rx='8' fill='%23ff5a1f'/%3E%3Cpath d='M18 9 28 26H8z' fill='white'/%3E%3C/svg%3E">
        @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/analytics.js'])
    </head>
    <body class="min-h-screen overflow-x-clip">
        <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:rounded-full focus:bg-ink focus:px-4 focus:py-2 focus:text-white">{{ $site->content('global', 'nav.skip_to_content', 'Lewati ke konten') }}</a>

        <main id="main">
            {{ $slot }}
        </main>

        <x-site.footer />
    </body>
</html>
