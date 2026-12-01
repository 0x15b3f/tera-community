<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
@php
    $siteName = setting('site.name', 'تيره');
    $pageTitle = $fullTitle ?? (($title ?? 'الرئيسية').' — '.$siteName.' (تيرة)');
    $pageDescription = $description ?? (setting('site.tagline', 'دليل خدمات القرية').' — '.setting('site.hero_sub'));
    $pageUrl = $canonical ?? url()->current();
    $pageImage = $ogImage ?? asset('images/og-cover.png');
    $pageType = $ogType ?? 'website';
    $pageNoindex = $noindex ?? false;
@endphp
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <meta name="keywords" content="{{ $keywords ?? 'تيره, تيرة, قرية تيره, قرية تيرة, دليل خدمات تيره, مطاعم تيره, صيدليات تيره, عيادات تيره, مدرسين تيره, سناتر تيره, أخبار تيره' }}">
    <meta name="robots" content="{{ $pageNoindex ? 'noindex, follow' : 'index, follow, max-image-preview:large, max-snippet:-1' }}">
    <link rel="canonical" href="{{ $pageUrl }}">
    <meta name="geo.region" content="EG">
    <meta property="og:site_name" content="{{ $siteName }} — دليل خدمات القرية">
    <meta property="og:locale" content="ar_AR">
    <meta property="og:type" content="{{ $pageType }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ $pageUrl }}">
    <meta property="og:image" content="{{ $pageImage }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    <meta name="twitter:image" content="{{ $pageImage }}">
    @if (config('tera.google_verification'))
    <meta name="google-site-verification" content="{{ config('tera.google_verification') }}">
    @endif
    @if (config('tera.bing_verification'))
    <meta name="msvalidate.01" content="{{ config('tera.bing_verification') }}">
    @endif
    @isset($schema)
    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
    @endisset
    <script>
    (function () {
        var d = document.documentElement;
        function pref() { try { return localStorage.getItem('tera-theme'); } catch (e) { return null; } }
        function apply(t) {
            if (!t) t = (window.matchMedia && matchMedia('(prefers-color-scheme: dark)').matches) ? 'dark' : 'light';
            d.setAttribute('data-theme', t);
            var m = document.querySelector('meta[name=theme-color]');
            if (m) m.setAttribute('content', t === 'dark' ? '#0F1613' : '#0F5138');
        }
        apply(pref());
        window.teraTheme = function () {
            var t = d.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            try { localStorage.setItem('tera-theme', t); } catch (e) {}
            apply(t);
        };
        document.addEventListener('livewire:navigated', function () { apply(pref()); });
    })();
    </script>
    <meta name="author" content="Ismail Mohamed, محمد فوزي">
    <meta name="theme-color" content="#0F5138">
    <link rel="icon" href="{{ asset('images/logo-icon.svg') }}" type="image/svg+xml">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}" crossorigin="use-credentials">
    <link rel="apple-touch-icon" href="{{ asset('icons/apple-touch-icon.png') }}">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="تيره">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ @filemtime(public_path('css/app.css')) ?: 1 }}">
    @livewireStyles
    @stack('head')
</head>
<body>
<div class="page">
    <x-partials.icons />

    {{ $slot }}

    <x-partials.credit />
</div>
@php
    $navActive = match (true) {
        request()->routeIs('home') => 'home',
        request()->routeIs('nearby') => 'nearby',
        request()->routeIs('offers') => 'offers',
        request()->routeIs('community') => 'community',
        request()->routeIs('more', 'category') => 'more',
        default => '',
    };
@endphp
<x-partials.bnav :active="$navActive" />
@livewireScripts
<script src="{{ asset('pwa-install.js') }}?v=3" defer></script>
<script src="{{ asset('js/share.js') }}?v={{ @filemtime(public_path('js/share.js')) ?: 1 }}" defer></script>
</body>
</html>
