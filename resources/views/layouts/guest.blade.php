<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/png" href="{{ asset('images/masjid-ar-raudhah.png') }}">
        <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen flex flex-col font-sans text-slate-800 antialiased">
        <div class="w-full flex-1 flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-ivory">
            <div>
                <a href="/" class="flex items-center gap-3">
                    <x-application-logo class="h-12 w-12 shrink-0 rounded-lg" />
                    <span>
                        <span class="block font-display text-lg font-bold leading-tight text-masjid-900">Masjid Ar-Raudhah</span>
                        <span class="block text-xs text-slate-500">Sistem Informasi Masjid</span>
                    </span>
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 overflow-hidden rounded-2xl border border-masjid-100 bg-white px-6 py-5 shadow-sm sm:mt-8 sm:px-7">
                {{ $slot }}
            </div>
        </div>
        @include('layouts.password-visibility')
    </body>
</html>
