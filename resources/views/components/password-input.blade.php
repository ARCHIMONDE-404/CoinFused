@props(['eyeOffWhenHidden' => false])

<div class="relative" x-data="{ passwordVisible: false, eyeOffWhenHidden: @js((bool) $eyeOffWhenHidden) }">
    <input
        type="password"
        x-bind:type="passwordVisible ? 'text' : 'password'"
        {{ $attributes->merge(['class' => 'pr-12']) }}
    >

    <button
        type="button"
        data-password-visibility-toggle
        class="absolute inset-y-0 right-0 inline-flex w-12 items-center justify-center rounded-r-xl text-plum-600 transition hover:text-plum-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-plum-500"
        aria-label="Show password"
        x-bind:aria-label="passwordVisible ? 'Hide password' : 'Show password'"
        x-bind:aria-pressed="passwordVisible ? 'true' : 'false'"
        x-on:click="passwordVisible = ! passwordVisible"
    >
        <svg
            x-show="passwordVisible === eyeOffWhenHidden"
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            class="h-5 w-5"
            aria-hidden="true"
        >
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.5-6.75 9.75-6.75S21.75 12 21.75 12s-3.5 6.75-9.75 6.75S2.25 12 2.25 12Z" />
            <circle cx="12" cy="12" r="3" />
        </svg>

        <template x-if="passwordVisible !== eyeOffWhenHidden">
            <svg
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                class="h-5 w-5"
                aria-hidden="true"
            >
                <path stroke-linecap="round" stroke-linejoin="round" d="m3 3 18 18M10.58 10.59a2 2 0 0 0 2.83 2.83" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.88 5.24A10.7 10.7 0 0 1 12 5.04c6.25 0 9.75 6.96 9.75 6.96a16.8 16.8 0 0 1-3.12 3.9M6.23 6.23C3.66 8.01 2.25 12 2.25 12s3.5 6.96 9.75 6.96c1.33 0 2.5-.3 3.51-.78" />
            </svg>
        </template>
    </button>
</div>
