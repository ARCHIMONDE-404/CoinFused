<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Coinfused') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100 print:bg-white">

            <div class="print:hidden">
                @include('layouts.navigation')
            </div>

            <div class="hidden print:block max-w-5xl mx-auto px-4 pt-6">
                <h1 class="text-2xl font-bold text-gray-900">Coinfused</h1>
                <p class="text-sm text-gray-600">
                    {{ Auth::user()->name }} &middot; Printed {{ now()->format('F j, Y') }}
                </p>
                <hr class="mt-3">
            </div>

            @isset($header)
                <header class="bg-white shadow print:shadow-none">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>