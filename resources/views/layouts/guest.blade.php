<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 relative overflow-hidden">
            <!-- Background Image -->
            <div class="fixed inset-0 z-0">
                <img src="{{ asset('images/background.jpg') }}" 
                     alt="Background" 
                     class="w-full h-full object-cover"
                     style="object-position: center 40%;"
                     onerror="this.style.display='none'; this.parentElement.classList.add('bg-gray-100')">
                <div class="absolute inset-0 bg-black bg-opacity-50"></div>
            </div>

            <div class="relative z-50">
                <a href="/" class="inline-block">
                    <div class="bg-white rounded-full flex items-center justify-center mx-auto" style="width: 175px; height: 175px;">
                        <img src="{{ asset('images/logo.png') }}" 
                             alt="Logo" 
                             style="width: 143px; height: 143px;"
                             onerror="this.onerror=null; this.parentElement.innerHTML='<x-application-logo class=\'w-20 h-20 fill-current text-gray-500\' />'">
                    </div>
                </a>
            </div>

            <div class="w-full sm:max-w-md px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg relative z-10" style="margin-top: -88px; padding-top: 104px;">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
