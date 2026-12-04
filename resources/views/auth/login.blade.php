<x-guest-layout>
    <div class="mb-6 text-center">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-plum-500">Welcome back</p>
        <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-plum-950">Log in to Coinfused</h1>
        <p class="mt-2 text-sm text-plum-600">Pick up where you left off with your money plan.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="Email address" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" value="Password" />

            <x-password-input id="password" class="block mt-1 w-full"
                              :eye-off-when-hidden="true"
                              name="password"
                              required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between gap-3 mt-5">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-plum-300 text-plum-600 shadow-sm focus:ring-plum-500" name="remember">
                <span class="ms-2 text-sm text-plum-700">{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm font-semibold text-plum-700 underline decoration-plum-300 underline-offset-4 hover:text-plum-950 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-plum-500 rounded" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif
        </div>

        <x-primary-button class="mt-6 w-full justify-center">
            {{ __('Log in') }}
        </x-primary-button>

        @if (Route::has('register'))
            <div class="mt-6 pt-5 border-t border-plum-100 text-center">
                <p class="text-sm text-plum-600 mb-3">New to Coinfused?</p>
                <a href="{{ route('register') }}"
                   class="w-full inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-plum-50 border border-plum-300 text-sm font-semibold text-plum-800 hover:bg-plum-100 transition">
                    Create an Account
                </a>
            </div>
        @endif
    </form>
</x-guest-layout>
