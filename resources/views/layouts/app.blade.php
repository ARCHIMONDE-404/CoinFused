<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Coinfused') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600|plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-plum-900 bg-plum-50 print:bg-white">
        <div x-data="{ sidebarOpen: false }" class="min-h-screen flex bg-gradient-to-br from-[#FAF7FF] via-[#F5EEFF] to-[#EFE5FE] print:block print:bg-white">

            @include('layouts.navigation')

            <div class="flex-1 min-w-0 flex flex-col pt-16 lg:pt-0 print:pt-0 print:block">

                <!-- Print-only Header -->
                <div class="hidden print:block max-w-5xl mx-auto px-4 pt-4 pb-3 border-b border-gray-300 mb-4">
                    <div class="flex items-baseline justify-between">
                        <h1 class="text-2xl font-bold text-gray-900">Coinfused</h1>
                        <span class="text-xs text-gray-500">Your money, minus the mystery.</span>
                    </div>
                    <p class="text-sm text-gray-600 mt-1">
                        {{ Auth::user()->name }} &middot; Printed {{ now()->format('F j, Y') }}
                    </p>
                </div>

                <!-- Desktop Top Bar -->
                <header class="hidden lg:flex items-center justify-between px-8 pt-6 pb-2 print:hidden">
                    <div>
                        @isset($header)
                            {{ $header }}
                        @endisset
                    </div>

                    <div class="flex items-center gap-3">
                        <a href="/monthly-money"
                           title="Set Monthly Money"
                           class="w-9 h-9 rounded-full bg-white/90 border border-plum-200 flex items-center justify-center text-plum-600 hover:bg-plum-100 transition shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </a>

                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button class="inline-flex items-center gap-2.5 pl-1.5 pr-3 py-1.5 rounded-full bg-white/90 border border-plum-200 text-sm font-semibold text-plum-900 hover:bg-white transition shadow-sm">
                                    <span class="w-7 h-7 rounded-full bg-gradient-to-br from-plum-500 to-plum-700 text-white flex items-center justify-center text-xs font-bold">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </span>
                                    <span>Hello, {{ Auth::user()->name }}!</span>
                                    <svg class="w-4 h-4 text-plum-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <x-dropdown-link :href="route('profile.edit')">
                                    {{ __('Profile') }}
                                </x-dropdown-link>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link :href="route('logout')"
                                            onclick="event.preventDefault(); this.closest('form').submit();">
                                        {{ __('Log Out') }}
                                    </x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    </div>
                </header>

                <!-- Mobile Subpage Header -->
                @isset($header)
                    <div class="lg:hidden px-4 pt-4 pb-1 print:hidden">
                        {{ $header }}
                    </div>
                @endisset

                <!-- Page Content -->
                <main class="flex-1 px-4 sm:px-6 lg:px-8 pb-10 pt-3 lg:pt-4 print:p-0">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
