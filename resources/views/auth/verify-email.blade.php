<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-6 text-center">
        <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-plum-100 text-plum-700" aria-hidden="true">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5v10.5H3.75zM4.5 7.5l7.5 6 7.5-6" />
            </svg>
        </div>
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-plum-500">Step 2 of 2</p>
        <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-plum-950">Check your email</h1>
        <p class="mt-2 text-sm leading-6 text-plum-700">
            Enter the 6-digit code we sent to <strong class="break-all text-plum-950">{{ $user->email }}</strong> to unlock your Coinfused dashboard.
        </p>
    </div>

    <div class="mb-5 space-y-2 rounded-2xl border border-plum-200 bg-plum-50/80 p-4 text-sm leading-5 text-plum-800">
        <p class="flex gap-2"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-plum-500" aria-hidden="true"></span><span>Check your Gmail inbox for the Coinfused verification email.</span></p>
        <p class="flex gap-2"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-plum-500" aria-hidden="true"></span><span>Can&rsquo;t find it? Check your spam or junk folder.</span></p>
        <p class="flex gap-2"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-plum-500" aria-hidden="true"></span><span>Your code expires after <strong>10 minutes</strong>. You can request a new code below.</span></p>
    </div>

    @if (session('status') === 'verification-code-sent')
        <p class="mb-4 text-center text-sm font-medium text-green-700">
            A new verification code has been sent.
        </p>
    @endif

    @if (session('verification_delivery_error'))
        <p class="mb-4 text-center text-sm font-medium text-red-700" role="alert">
            {{ session('verification_delivery_error') }}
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
                class="mt-1 block w-full rounded-xl border-plum-300 bg-white py-3 text-center text-2xl font-bold tracking-[0.65em] text-plum-900 shadow-sm focus:border-plum-500 focus:ring-plum-500"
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

            <div
                x-data="{ remainingSeconds: {{ max(0, (int) $resendAvailableIn) }} }"
                x-init="const countdown = setInterval(() => { if (remainingSeconds > 0) remainingSeconds--; if (remainingSeconds === 0) clearInterval(countdown); }, 1000)"
            >
                <button
                    type="submit"
                    @disabled($resendAvailableIn > 0)
                    x-bind:disabled="remainingSeconds > 0"
                    class="text-sm font-medium text-plum-700 underline decoration-plum-300 underline-offset-4 hover:text-plum-900 disabled:cursor-not-allowed disabled:text-plum-400 disabled:no-underline"
                >
                    <span x-show="remainingSeconds === 0" @if ($resendAvailableIn > 0) style="display: none" @endif>
                        Send a new code
                    </span>
                    <span x-show="remainingSeconds > 0" @if ($resendAvailableIn === 0) style="display: none" @endif>
                        Resend available in
                        <span x-text="String(Math.floor(remainingSeconds / 60)).padStart(2, '0') + ':' + String(remainingSeconds % 60).padStart(2, '0')">{{ sprintf('%02d:%02d', intdiv((int) $resendAvailableIn, 60), (int) $resendAvailableIn % 60) }}</span>
                    </span>
                </button>
            </div>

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
