<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <x-menu-icon icon="master-role" class="w-6 h-6 text-info" />
            <h2 class="font-semibold text-xl text-base-content leading-tight">Tambah Role</h2>
        </div>
    </x-slot>

    <div class="max-w-xl mx-auto">
        <x-card>
            <form method="POST" action="{{ route('master-role.store') }}" class="space-y-5">
                @csrf
                <div>
                    <x-input-label for="name" value="Nama Role" />
                    <x-text-input id="name" name="name" type="text" :value="old('name')" required autofocus />
                    <x-input-error :messages="$errors->get('name')" />
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <a href="{{ route('master-role.index') }}" class="btn btn-ghost">Batal</a>
                    <x-primary-button>Simpan</x-primary-button>
                </div>
            </form>
        </x-card>
    </div>
</x-app-layout>
