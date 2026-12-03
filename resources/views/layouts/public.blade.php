<!DOCTYPE html>
<html lang="{{ $locale ?? 'fr' }}" dir="{{ !empty($isRtl) ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name'))</title>
    <meta name="theme-color" content="{{ $themeVars['--brand-primary'] ?? '#3B1B8F' }}">

    @if (!empty($themeVars))
        <style>
            :root {
                @foreach ($themeVars as $var => $value)
                    {{ $var }}: {{ $value }};
                @endforeach
            }
        </style>
    @else
        <style>
            :root {
                --brand-primary: #3B1B8F;
                --brand-accent: #FFF000;
                --brand-dark: #000000;
                --brand-light: #FFFFFF;
                --brand-on-primary: #FFFFFF;
                --brand-accent-on-primary: #FFF000;
                --brand-on-accent: #3B1B8F;
                --brand-on-light: #000000;
                --brand-primary-on-light: #3B1B8F;
                --brand-on-dark: #FFFFFF;
                --brand-accent-on-dark: #FFF000;
            }
        </style>
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="brand-page min-h-screen antialiased selection:bg-yellow-300 selection:text-black">
    @yield('content')
</body>
</html>
