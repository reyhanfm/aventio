<section class="space-y-4">
    <header>
        <h2 class="text-lg font-semibold text-error">
            {{ __('Delete Account') }}
        </h2>
        <p class="mt-1 text-sm text-base-content/50">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
        </p>
    </header>

    <form method="post" action="{{ route('profile.destroy') }}" id="delete-account-form" class="space-y-4">
        @csrf
        @method('delete')

        <div class="max-w-sm">
            <x-input-label for="password" value="{{ __('Password') }}" />
            <x-text-input
                id="password"
                name="password"
                type="password"
                placeholder="{{ __('Password') }}"
            />
            <x-input-error :messages="$errors->userDeletion->get('password')" />
            <p class="text-xs text-base-content/40 mt-1">{{ __('Masukkan password untuk mengonfirmasi penghapusan akun.') }}</p>
        </div>

        <button
            type="button"
            class="btn btn-error text-white gap-2"
            x-data
            x-on:click="$dispatch('confirm-action', {
                formId: 'delete-account-form',
                title: @js(__('Are you sure you want to delete your account?')),
                message: @js(__('Once your account is deleted, all of its resources and data will be permanently deleted. This action cannot be undone.')),
                confirmText: @js(__('Delete Account')),
                variant: 'error',
            })"
        >
            {{ __('Delete Account') }}
        </button>
    </form>
</section>
