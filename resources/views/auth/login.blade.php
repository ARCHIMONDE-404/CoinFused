<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-plum-300 text-plum-600 shadow-sm focus:ring-plum-500" name="remember">
                <span class="ms-2 text-sm text-plum-700">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-plum-600 hover:text-plum-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-plum-500" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>

        @if (Route::has('register'))
            <div class="mt-6 pt-5 border-t border-plum-100 text-center">
                <p class="text-sm text-plum-700 mb-3">Don&rsquo;t have an account yet?</p>
                <a href="{{ route('register') }}"
                   class="w-full inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-plum-50 border border-plum-300 text-sm font-semibold text-plum-800 hover:bg-plum-100 transition">
                    Create an Account
                </a>
            </div>
        @endif
    </form>
</x-guest-layout>
