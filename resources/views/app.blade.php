<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        
        {{-- Content Security Policy - Allow Vite dev server in development --}}

        <link rel="stylesheet" href="{{ asset('css/critical-theme.css') }}">

        {{-- Class + data-theme only (no element.style — CSP style-src) --}}
        <script>
            (function() {
                const savedTheme = localStorage.getItem('theme');
                const theme = savedTheme === 'light' || savedTheme === 'dark' ? savedTheme : 'dark';
                if (!savedTheme) {
                    localStorage.setItem('theme', 'dark');
                }
                document.documentElement.classList.remove('light', 'dark');
                document.documentElement.classList.add(theme);
                document.documentElement.setAttribute('data-theme', theme);
            })();
        </script>


        <title inertia>{{ config('app.name', 'Laravel') }}</title>

        {{-- Google Analytics 4 - zziippee --}}
        @if(\App\Services\GoogleAnalyticsService::isEnabled())
        {!! \App\Services\GoogleAnalyticsService::getTrackingScript() !!}
        @endif


        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        {{-- Ziggy routes: set on globalThis from Inertia shared props in resources/js/app.ts (Vite modules cannot see Blade @routes const Ziggy) --}}
        @vite(['resources/js/app.ts', "resources/js/pages/{$page['component']}.vue"])
        @inertiaHead
    </head>
    <body class="font-sans antialiased">
        @inertia
    </body>
</html>
