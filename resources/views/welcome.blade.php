<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Coinfused</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center font-sans antialiased">
    <div class="text-center px-6">
        <h1 class="text-5xl font-bold text-gray-900">Coinfused</h1>
        <p class="mt-3 text-lg text-gray-600">Your money, minus the mystery.</p>
        <p class="mt-2 text-gray-500">Track your expenses, income, and savings in one place.</p>

        <div class="mt-8 flex justify-center gap-4">
            @auth
                <a href="{{ route('dashboard') }}"
                   class="bg-gray-800 text-white px-6 py-2 rounded-md hover:bg-gray-700">Go to Dashboard</a>
            @else
                <a href="{{ route('login') }}"
                   class="bg-gray-800 text-white px-6 py-2 rounded-md hover:bg-gray-700">Log In</a>
                <a href="{{ route('register') }}"
                   class="bg-white text-gray-800 border border-gray-300 px-6 py-2 rounded-md hover:bg-gray-50">Create an Account</a>
            @endauth
        </div>
    </div>
</body>
</html>