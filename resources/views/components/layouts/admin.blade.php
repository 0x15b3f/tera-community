<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'لوحة التحكم' }} — {{ setting('site.name', 'تيره') }}</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" href="{{ asset('images/logo-icon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ @filemtime(public_path('css/app.css')) ?: 1 }}">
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
    @livewireStyles
</head>
<body>
<x-partials.icons />

{{ $slot }}
@livewireScripts
</body>
</html>
