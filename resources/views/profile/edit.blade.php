<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <x-menu-icon icon="master-user" class="w-6 h-6 text-primary" />
            <h2 class="font-semibold text-xl text-base-content leading-tight">{{ __('Profile') }}</h2>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto space-y-6">
        <x-card>
            @include('profile.partials.update-profile-information-form')
        </x-card>

        <x-card>
            @include('profile.partials.update-password-form')
        </x-card>

        <x-card>
            @include('profile.partials.delete-user-form')
        </x-card>
    </div>
</x-app-layout>
