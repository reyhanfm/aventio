<x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="text-xl font-bold text-base-content">Konfirmasi Password</h1>
    </div>

    <p class="text-sm text-base-content/60 mb-4">
        {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
    </p>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="password" value="Password" />
            <x-text-input id="password"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <x-primary-button class="w-full mt-2">
            {{ __('Confirm') }}
        </x-primary-button>
    </form>
</x-guest-layout>
