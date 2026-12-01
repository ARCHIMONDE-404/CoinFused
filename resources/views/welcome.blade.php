<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Coinfused') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600|plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-[#FAF7FF] via-[#F2EAFF] to-[#E6D6FE] text-plum-900 font-sans antialiased flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-4xl">
        <div class="bg-white/90 backdrop-blur-sm border border-plum-200 rounded-3xl shadow-xl shadow-plum-300/25 overflow-hidden">
            <div class="grid grid-cols-1 md:grid-cols-12 items-center">
                <div class="md:col-span-7 p-8 sm:p-10">
                    <x-coinfused-logo size="lg" />

                    <p class="mt-4 inline-block px-3.5 py-1 rounded-full bg-plum-100 text-plum-700 text-xs font-bold tracking-wide">
                        &ldquo;Your money, minus the mystery.&rdquo;
                    </p>

                    <h1 class="mt-4 text-3xl sm:text-4xl font-extrabold text-plum-900 leading-tight">
                        Track your monthly money, expenses, income, and savings in one cozy place.
                    </h1>

                    <p class="mt-3 text-sm sm:text-base text-plum-700 leading-relaxed">
                        Built for computers and mobile devices so your personal financial records stay organized and easy to review anytime.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-3">
                        @auth
                            <a href="{{ route('dashboard') }}"
                               class="inline-flex items-center justify-center px-6 py-3 rounded-2xl bg-gradient-to-r from-plum-500 to-plum-600 text-white font-semibold shadow-md shadow-plum-500/25 hover:from-plum-600 hover:to-plum-700 transition">
                                Go to Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                               class="inline-flex items-center justify-center px-6 py-3 rounded-2xl bg-gradient-to-r from-plum-500 to-plum-600 text-white font-semibold shadow-md shadow-plum-500/25 hover:from-plum-600 hover:to-plum-700 transition">
                                Log In
                            </a>
                            <a href="{{ route('register') }}"
                               class="inline-flex items-center justify-center px-6 py-3 rounded-2xl bg-white text-plum-800 border border-plum-300 font-semibold hover:bg-plum-50 transition">
                                Create an Account
                            </a>
                        @endauth
                    </div>
                </div>

                <div class="md:col-span-5 bg-gradient-to-br from-[#EFE5FF] to-[#DFC8FC] p-8 flex flex-col items-center justify-center text-center h-full border-t md:border-t-0 md:border-l border-plum-200">
                    <x-cat-coin class="w-44 h-44" />
                    <p class="mt-3 text-base font-extrabold text-plum-900">Track, organize, be in control!</p>
                    <p class="mt-1 text-xs text-plum-700">Simple personal expense tracking by Group 2</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
