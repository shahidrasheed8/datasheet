<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('layouts.head')
</head>

<body>
    <div class="app">
        @include('layouts.navigation')

        <main class="main">
            <div class="main-inner">
                @isset($header)
                    <div class="topbar">{{ $header }}</div>
                @endisset

                {{ $slot }}
            </div>
        </main>
    </div>
</body>

</html>
