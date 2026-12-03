<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-xl sm:text-2xl text-plum-900 leading-tight">
            {{ __('Settings') }}
        </h2>
    </x-slot>

    <div class="max-w-5xl mx-auto space-y-5">
        <section class="p-5 sm:p-8 bg-white rounded-3xl border border-plum-200/80 shadow-sm" aria-labelledby="appearance-heading">
            <div class="flex flex-wrap items-center justify-between gap-5">
                <div>
                    <h3 id="appearance-heading" class="text-lg font-extrabold text-plum-900">{{ __('Appearance') }}</h3>
                    <p class="mt-1 text-sm text-plum-600">{{ __('Choose the look that feels comfortable. Your choice is saved on this device and applies across Coinfused.') }}</p>
                    <p class="mt-3 text-sm font-semibold text-plum-700" data-theme-label aria-live="polite">Light mode is on</p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-sm font-semibold text-plum-700">{{ __('Light / Dark') }}</span>
                    <x-theme-toggle />
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
