@props(['seo', 'tone' => 'paper'])
<!DOCTYPE html>
<html lang="en-IN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">

    <title>{{ $seo->title }}</title>
    <meta name="description" content="{{ $seo->description }}">
    <link rel="canonical" href="{{ $seo->canonical }}">
    <meta name="robots" content="{{ $seo->index && app()->environment('production') ? 'index, follow, max-image-preview:large, max-snippet:-1' : 'noindex, nofollow' }}">

    {{-- Open Graph / social --}}
    <meta property="og:type" content="{{ $seo->type }}">
    <meta property="og:site_name" content="{{ config('site.name') }}">
    <meta property="og:locale" content="{{ config('site.locale') }}">
    <meta property="og:title" content="{{ $seo->title }}">
    <meta property="og:description" content="{{ $seo->description }}">
    <meta property="og:url" content="{{ $seo->canonical }}">
    <meta property="og:image" content="{{ $seo->image }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ config('site.name') }} — {{ config('site.tagline') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seo->title }}">
    <meta name="twitter:description" content="{{ $seo->description }}">
    <meta name="twitter:image" content="{{ $seo->image }}">

    {{-- Icons & app --}}
    <link rel="icon" href="/favicon.ico" sizes="32x32">
    <link rel="icon" href="/icons/icon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/icons/apple-touch-icon.png">
    <link rel="manifest" href="/site.webmanifest">
    <meta name="theme-color" content="#f7f9f9">
    <meta name="format-detection" content="telephone=no">

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script type="application/ld+json">{!! $seo->jsonLd() !!}</script>

    {{-- Prefetch/prerender internal pages on hover for near-instant navigation (Chromium). --}}
    <script type="speculationrules">
    {"prerender":[{"where":{"and":[{"href_matches":"/*"},{"not":{"href_matches":"/contact*"}},{"not":{"selector_matches":"[rel~=nofollow]"}}]},"eagerness":"moderate"}],
     "prefetch":[{"where":{"href_matches":"/contact"},"eagerness":"moderate"}]}
    </script>
</head>
<body class="min-h-dvh flex flex-col {{ request()->routeIs('home') ? 'is-home' : '' }}">
    <a href="#main" class="skip-link">Skip to content</a>

    @include('partials.header')

    <main id="main" class="flex-1">
        {{ $slot }}
    </main>

    @include('partials.footer')
</body>
</html>
