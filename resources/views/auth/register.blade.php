<x-guest-layout>
    <div class="mb-5 text-center">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-plum-500">A clearer money routine starts here</p>
        <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-plum-950">Create your account</h1>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-password-input id="password" class="block mt-1 w-full" :eye-off-when-hidden="true"
                              name="password"
                              required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-password-input id="password_confirmation" class="block mt-1 w-full" :eye-off-when-hidden="true"
                              name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="mt-6 flex flex-col-reverse items-center justify-between gap-4 sm:flex-row">
            <a class="text-sm font-semibold text-plum-700 underline decoration-plum-300 underline-offset-4 hover:text-plum-950" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="w-full justify-center sm:w-auto">
                Create account
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
