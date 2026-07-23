<x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="text-xl font-bold text-base-content">Selamat datang kembali</h1>
        <p class="text-sm text-base-content/50 mt-1">Masuk untuk melanjutkan ke Aventio</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Username -->
        <div>
            <x-input-label for="username" value="Username" />
            <x-text-input id="username"
                            type="text"
                            name="username"
                            :value="old('username')"
                            required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('username')" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" value="Password" />
            <x-text-input id="password"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <!-- Remember Me -->
        <label class="flex items-center gap-2 cursor-pointer w-fit">
            <input id="remember_me" type="checkbox" class="checkbox checkbox-sm checkbox-primary" name="remember">
            <span class="text-sm text-base-content/70">{{ __('Remember me') }}</span>
        </label>

        <x-primary-button class="w-full mt-2">
            {{ __('Log in') }}
        </x-primary-button>
    </form>
</x-guest-layout>
