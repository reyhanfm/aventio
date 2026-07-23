<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <x-menu-icon icon="master-user" class="w-6 h-6 text-primary" />
            <h2 class="font-semibold text-xl text-base-content leading-tight">Edit User</h2>
        </div>
    </x-slot>

    <div class="max-w-xl mx-auto">
        <x-card>
            <form method="POST" action="{{ route('master-user.update', $user->id) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <x-input-label for="name" value="Nama" />
                    <x-text-input id="name" name="name" type="text" :value="old('name', $user->name)" required autofocus />
                    <x-input-error :messages="$errors->get('name')" />
                </div>

                <div>
                    <x-input-label for="username" value="Username" />
                    <x-text-input id="username" name="username" type="text" :value="old('username', $user->username)" required />
                    <x-input-error :messages="$errors->get('username')" />
                </div>

                <div>
                    <x-input-label for="password" value="Password baru (kosongkan jika tidak diubah)" />
                    <x-text-input id="password" name="password" type="password" />
                    <x-input-error :messages="$errors->get('password')" />
                </div>

                <x-toggle name="is_active" label="Aktif" hint="User dapat login jika aktif" :checked="$user->is_active" />

                <div class="flex justify-end gap-2 pt-2">
                    <a href="{{ route('master-user.index') }}" class="btn btn-ghost">Batal</a>
                    <x-primary-button>Update</x-primary-button>
                </div>
            </form>
        </x-card>
    </div>
</x-app-layout>
