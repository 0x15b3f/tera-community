<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>{{ $title ?? 'الرئيسية' }} — {{ setting('site.name', 'تيره') }}</title>
    <meta name="description" content="{{ setting('site.tagline', 'دليل خدمات القرية') }} — {{ setting('site.hero_sub') }}">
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
<script src="{{ asset('pwa-install.js') }}?v=2" defer></script>
</body>
</html>
