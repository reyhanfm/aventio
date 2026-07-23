<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <x-menu-icon icon="master-user" class="w-6 h-6 text-primary" />
            <h2 class="font-semibold text-xl text-base-content leading-tight">Tambah User</h2>
        </div>
    </x-slot>

    <div class="max-w-xl mx-auto">
        <x-card>
            <form method="POST" action="{{ route('master-user.store') }}" class="space-y-5">
                @csrf

                <div>
                    <x-input-label for="name" value="Nama" />
                    <x-text-input id="name" name="name" type="text" :value="old('name')" required autofocus />
                    <x-input-error :messages="$errors->get('name')" />
                </div>

                <div>
                    <x-input-label for="username" value="Username" />
                    <x-text-input id="username" name="username" type="text" :value="old('username')" required />
                    <x-input-error :messages="$errors->get('username')" />
                </div>

                <div>
                    <x-input-label for="password" value="Password" />
                    <x-text-input id="password" name="password" type="password" required />
                    <x-input-error :messages="$errors->get('password')" />
                </div>

                <x-toggle name="is_active" label="Aktif" hint="User dapat login jika aktif" :checked="true" />

                <div class="flex justify-end gap-2 pt-2">
                    <a href="{{ route('master-user.index') }}" class="btn btn-ghost">Batal</a>
                    <x-primary-button>Simpan</x-primary-button>
                </div>
            </form>
        </x-card>
    </div>
</x-app-layout>
