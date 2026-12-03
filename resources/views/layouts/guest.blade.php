<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Coinfused') }}</title>

        <x-theme-bootstrap />

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600|plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-plum-900 antialiased">
        <div class="fixed right-4 top-4 z-50 print:hidden">
            <x-theme-toggle />
        </div>
        <div class="min-h-screen flex flex-col justify-center items-center px-4 py-8 bg-gradient-to-br from-[#FAF7FF] via-[#F2EAFF] to-[#E9DBFE]">
            <div class="text-center">
                <a href="/" class="inline-flex flex-col items-center">
                    <x-coinfused-logo size="lg" />
                </a>
                <p class="mt-2 text-sm text-plum-700 font-medium">Your money, minus the mystery.</p>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-7 bg-white/95 border border-plum-200 shadow-lg shadow-plum-300/20 rounded-3xl">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
