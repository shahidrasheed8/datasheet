<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('layouts.head')
</head>

<body>
    <main class="login-wrap">
        <div class="login-theme-wrap"><x-theme-toggle /></div>

        <svg class="flow-motif" viewBox="0 0 800 600" preserveAspectRatio="xMidYMid slice" fill="none" stroke-linecap="round" aria-hidden="true">
            <path d="M -20 480 C 150 480, 180 300, 340 300 S 520 120, 820 140" stroke="#2F7C84" stroke-width="2" stroke-dasharray="2 10" />
            <path d="M -20 180 C 120 220, 260 60, 430 90 S 640 260, 830 220" stroke="#3E4A52" stroke-width="1.5" stroke-dasharray="1 8" />
            <circle cx="150" cy="424" r="5" fill="#E8A33D" />
            <circle cx="640" cy="143" r="5" fill="#E8A33D" />
        </svg>

        <div class="login-card">
            <a href="/" class="logo"><x-application-logo /></a>
            @isset($title)
                <h1>{{ $title }}</h1>
            @endisset

            {{ $slot }}
        </div>

        <x-language-switcher />
    </main>
</body>

</html>
