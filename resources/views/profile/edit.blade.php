<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-xl sm:text-2xl text-plum-900 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="max-w-5xl mx-auto space-y-5">
        <div class="p-5 sm:p-8 bg-white rounded-3xl border border-plum-200/80 shadow-sm">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="p-5 sm:p-8 bg-white rounded-3xl border border-plum-200/80 shadow-sm">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="p-5 sm:p-8 bg-white rounded-3xl border border-plum-200/80 shadow-sm">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
