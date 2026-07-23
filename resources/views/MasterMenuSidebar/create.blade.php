<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Tambah Menu Sidebar</h2></x-slot>
    <div class="py-6"><div class="max-w-xl mx-auto sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('master-menu-sidebar.store') }}" class="bg-white shadow rounded-lg p-6 space-y-4">
            @csrf
            <div>
                <x-input-label for="parent_id" value="Menu Induk (opsional)" />
                <select id="parent_id" name="parent_id" class="mt-1 block w-full border-gray-300 rounded-md">
                    <option value="">-- Tanpa induk --</option>
                    @foreach ($parents as $parent)
                        <option value="{{ $parent->id }}">{{ $parent->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <x-input-label for="name" value="Nama Menu" />
                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name')" required />
            </div>
            <div>
                <x-input-label for="route" value="Nama Route (mis: master-user.index)" />
                <x-text-input id="route" name="route" type="text" class="mt-1 block w-full" :value="old('route')" />
            </div>
            <div>
                <x-input-label for="icon" value="Icon (mis: heroicon-o-users)" />
                <x-text-input id="icon" name="icon" type="text" class="mt-1 block w-full" :value="old('icon')" />
            </div>
            <div>
                <x-input-label for="permission_name" value="Permission untuk menampilkan menu" />
                <x-text-input id="permission_name" name="permission_name" type="text" class="mt-1 block w-full" :value="old('permission_name')" />
            </div>
            <div>
                <x-input-label for="sort_order" value="Urutan" />
                <x-text-input id="sort_order" name="sort_order" type="number" class="mt-1 block w-full" :value="old('sort_order', 0)" />
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" id="is_active" name="is_active" value="1" checked>
                <x-input-label for="is_active" value="Aktif" />
            </div>
            <div class="flex justify-end gap-2">
                <a href="{{ route('master-menu-sidebar.index') }}" class="px-4 py-2">Batal</a>
                <x-primary-button>Simpan</x-primary-button>
            </div>
        </form>
    </div></div>
</x-app-layout>
