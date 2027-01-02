<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">

<title>{{ config('app.name', 'Laravel') }}</title>

{{-- Runs before the page is drawn, so a dark page never flashes white. --}}
<script>
    (function (root) {
        var saved = null;
        try { saved = localStorage.getItem('theme'); } catch (e) {}
        root.setAttribute('data-theme', saved === 'dark' ? 'dark' : 'light');
        document.addEventListener('click', function (event) {
            if (! event.target.closest('[data-theme-toggle]')) return;
            var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            root.setAttribute('data-theme', next);
            try { localStorage.setItem('theme', next); } catch (e) {}
        });
    })(document.documentElement);
</script>

<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=ibm-plex-mono:500|inter:400,500,600,700|space-grotesk:600,700&display=swap" rel="stylesheet">

@vite(['resources/css/app.css', 'resources/js/app.js'])
@php
    $css = public_path('css/orcival.css');
@endphp
<link href="{{ asset('css/orcival.css') }}?v={{ is_file($css) ? filemtime($css) : 0 }}" rel="stylesheet">
