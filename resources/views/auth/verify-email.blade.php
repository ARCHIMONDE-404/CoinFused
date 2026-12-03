<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-6 text-center">
        <h1 class="text-xl font-bold text-plum-900">Verify your email</h1>
        <p class="mt-2 text-sm leading-6 text-plum-700">
            We sent a 6-digit code to <strong>{{ $user->email }}</strong>.
            Enter it below to finish creating your Coinfused account.
        </p>
        <p class="mt-1 text-xs text-plum-500">Your code expires in 10 minutes.</p>
    </div>

    @if (session('status') === 'verification-code-sent')
        <p class="mb-4 text-center text-sm font-medium text-green-700">
            A new verification code has been sent.
        </p>
    @endif

    <form method="POST" action="{{ route('verification.verify') }}">
        @csrf

        <div>
            <x-input-label for="code" value="Verification code" />
            <x-text-input
                id="code"
                name="code"
                type="text"
                inputmode="numeric"
                autocomplete="one-time-code"
                pattern="[0-9]{6}"
                maxlength="6"
                class="mt-1 block w-full text-center text-xl font-semibold tracking-[0.5em]"
                required
                autofocus
            />
            <x-input-error :messages="$errors->get('code')" class="mt-2" />
        </div>

        <div class="mt-5">
            <x-primary-button class="w-full justify-center">
                Verify email
            </x-primary-button>
        </div>
    </form>

    <div class="mt-5 flex flex-col items-center gap-4">
        <form method="POST" action="{{ route('verification.send') }}" class="text-center">
            @csrf

            <button type="submit" class="text-sm font-medium text-plum-700 underline decoration-plum-300 underline-offset-4 hover:text-plum-900">
                Send a new code
            </button>
            <x-input-error :messages="$errors->get('resend')" class="mt-2" />
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="rounded-md text-sm text-plum-500 underline underline-offset-4 hover:text-plum-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-plum-500 focus-visible:ring-offset-2">
                Log out
            </button>
        </form>
    </div>
</x-guest-layout>
