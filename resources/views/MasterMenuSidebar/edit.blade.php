<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <x-menu-icon icon="master-menu-sidebar" class="w-6 h-6 text-accent" />
            <h2 class="font-semibold text-xl text-base-content leading-tight">Edit Menu Sidebar</h2>
        </div>
    </x-slot>

    <div class="max-w-xl mx-auto">
        <x-card>
            <form method="POST" action="{{ route('master-menu-sidebar.update', $menu->id) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <x-input-label for="parent_id" value="Menu Induk (opsional)" />
                    <select id="parent_id" name="parent_id" class="select select-bordered w-full">
                        <option value="" @selected(old('parent_id', $menu->parent_id) === null)>-- Tanpa induk --</option>
                        @foreach ($parents as $parent)
                            @if ($parent->id !== $menu->id)
                                <option value="{{ $parent->id }}" @selected((string) old('parent_id', $menu->parent_id) === (string) $parent->id)>{{ $parent->name }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <div>
                    <x-input-label for="name" value="Nama Menu" />
                    <x-text-input id="name" name="name" type="text" :value="old('name', $menu->name)" required autofocus />
                    <x-input-error :messages="$errors->get('name')" />
                </div>

                <div>
                    <x-input-label for="route" value="Nama Route" />
                    <x-text-input id="route" name="route" type="text" :value="old('route', $menu->route)" />
                    <x-input-error :messages="$errors->get('route')" />
                </div>

                <div>
                    <x-input-label for="icon" value="Icon" />
                    <x-text-input id="icon" name="icon" type="text" :value="old('icon', $menu->icon)" />
                    <x-input-error :messages="$errors->get('icon')" />
                </div>

                <div>
                    <x-input-label for="permission_name" value="Permission untuk menampilkan menu" />
                    <x-text-input id="permission_name" name="permission_name" type="text" :value="old('permission_name', $menu->permission_name)" />
                    <x-input-error :messages="$errors->get('permission_name')" />
                </div>

                <div>
                    <x-input-label for="sort_order" value="Urutan" />
                    <x-text-input id="sort_order" name="sort_order" type="number" :value="old('sort_order', $menu->sort_order)" />
                    <x-input-error :messages="$errors->get('sort_order')" />
                </div>

                <x-toggle name="is_active" label="Aktif" hint="Tampilkan menu ini di sidebar" :checked="$menu->is_active" />

                <div class="flex justify-end gap-2 pt-2">
                    <a href="{{ route('master-menu-sidebar.index') }}" class="btn btn-ghost">Batal</a>
                    <x-primary-button>Update</x-primary-button>
                </div>
            </form>
        </x-card>
    </div>
</x-app-layout>
