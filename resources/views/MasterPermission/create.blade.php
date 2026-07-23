<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <x-menu-icon icon="master-permission" class="w-6 h-6 text-secondary" />
            <h2 class="font-semibold text-xl text-base-content leading-tight">Tambah Permission</h2>
        </div>
    </x-slot>

    <div class="max-w-xl mx-auto">
        <x-card>
            <form method="POST" action="{{ route('master-permission.store') }}" class="space-y-5">
                @csrf
                <div>
                    <x-input-label for="name" value="Nama Permission (mis: master-user.view)" />
                    <x-text-input id="name" name="name" type="text" :value="old('name')" required autofocus placeholder="module-name.action" />
                    <x-input-error :messages="$errors->get('name')" />
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <a href="{{ route('master-permission.index') }}" class="btn btn-ghost">Batal</a>
                    <x-primary-button>Simpan</x-primary-button>
                </div>
            </form>
        </x-card>
    </div>
</x-app-layout>
