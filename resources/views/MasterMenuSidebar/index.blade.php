<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4 flex-wrap">
            <div class="flex items-center gap-3">
                <span class="w-10 h-10 rounded-xl bg-accent/10 flex items-center justify-center shrink-0">
                    <x-menu-icon icon="master-menu-sidebar" class="w-5 h-5 text-accent" />
                </span>
                <div>
                    <h2 class="font-semibold text-xl text-base-content leading-tight">Master Menu Sidebar</h2>
                    <p class="text-sm text-base-content/50 mt-0.5">Susun navigasi sidebar dinamis, termasuk menu bertingkat.</p>
                </div>
            </div>
            @can('master-menu-sidebar.create')
                <button
                    type="button"
                    class="inline-flex items-center gap-1.5 rounded-full bg-primary pl-3.5 pr-4 py-2 text-sm font-semibold text-primary-content shadow-lg shadow-primary/30 transition-all hover:-translate-y-0.5 hover:shadow-xl hover:shadow-primary/40 active:translate-y-0"
                    x-data
                    x-on:click="$dispatch('open-modal', 'menu-create')"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                    Tambah Menu
                </button>
            @endcan
        </div>
    </x-slot>

    <div class="space-y-4">
        <div class="flex items-center justify-between gap-4 flex-wrap">
            <x-search-form placeholder="Cari menu" />
            <p class="text-sm text-base-content/50">
                <span class="font-medium text-base-content/70">{{ count($menus) }}</span> menu
            </p>
        </div>

        <x-card :padded="false">
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr class="text-xs font-semibold uppercase tracking-wide text-base-content/40 border-base-300/60">
                            <th class="py-3">Nama Menu</th>
                            <th>Route</th>
                            <th>Permission</th>
                            <th>Urutan</th>
                            <th>Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($menus as $menu)
                            <tr class="stagger-item animate-fade-in-up hover:bg-base-200/50 border-base-300/60">
                                <td class="font-medium">
                                    @if ($menu->parent_id)
                                        <span class="text-base-content/30 mr-1">↳</span>
                                    @endif
                                    {{ $menu->name }}
                                </td>
                                <td class="text-base-content/60 font-mono text-xs">{{ $menu->route ?: '—' }}</td>
                                <td class="text-base-content/60 font-mono text-xs">{{ $menu->permission_name ?: '—' }}</td>
                                <td><span class="badge badge-ghost bg-base-200">{{ $menu->sort_order }}</span></td>
                                <td><x-status-badge :active="$menu->is_active" /></td>
                                <td class="text-right">
                                    <div class="flex justify-end gap-1">
                                        @can('master-menu-sidebar.edit')
                                            <x-icon-action-button
                                                color="primary"
                                                tip="Edit"
                                                x-data
                                                x-on:click="$dispatch('open-modal', 'menu-edit-{{ $menu->id }}')"
                                            >
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                                </svg>
                                            </x-icon-action-button>
                                        @endcan
                                        @can('master-menu-sidebar.delete')
                                            <x-delete-button
                                                :action="route('master-menu-sidebar.destroy', $menu->id)"
                                                :id="'delete-menu-' . $menu->id"
                                                title="Hapus menu ini?"
                                                :message="'Menu ' . $menu->name . ' akan dihapus dari sidebar. Menu anak di bawahnya bisa jadi ikut terpengaruh.'"
                                            >Hapus</x-delete-button>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <x-empty-state title="Belum ada menu" description="Tambahkan menu untuk membangun navigasi sidebar dinamis." />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>
    </div>

    @push('modals')
    {{-- Modal: Tambah Menu --}}
    @can('master-menu-sidebar.create')
        <x-form-modal
            name="menu-create"
            :action="route('master-menu-sidebar.store')"
            title="Tambah Menu Sidebar"
            submitLabel="Simpan"
        >
            @php $isThisForm = old('_form_id') === 'menu-create'; @endphp

            <div>
                <x-input-label for="create-menu-parent" value="Menu Induk (opsional)" />
                <select id="create-menu-parent" name="parent_id" class="select select-bordered w-full">
                    <option value="" @selected(($isThisForm ? old('parent_id') : null) === null)>-- Tanpa induk --</option>
                    @foreach ($parents as $parent)
                        <option value="{{ $parent->id }}" @selected($isThisForm && (string) old('parent_id') === (string) $parent->id)>{{ $parent->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <x-input-label for="create-menu-name" value="Nama Menu" />
                <x-text-input id="create-menu-name" name="name" type="text" :value="$isThisForm ? old('name') : null" required autofocus />
                @if ($isThisForm)
                    <x-input-error :messages="$errors->get('name')" />
                @endif
            </div>

            <div>
                <x-input-label for="create-menu-route" value="Nama Route (mis: master-user.index)" />
                <x-text-input id="create-menu-route" name="route" type="text" :value="$isThisForm ? old('route') : null" placeholder="master-user.index" />
                @if ($isThisForm)
                    <x-input-error :messages="$errors->get('route')" />
                @endif
            </div>

            <div>
                <x-input-label for="create-menu-icon" value="Icon (mis: master-user)" />
                <x-text-input id="create-menu-icon" name="icon" type="text" :value="$isThisForm ? old('icon') : null" placeholder="dashboard | master-user | master-role | master-permission | master-menu-sidebar" />
                @if ($isThisForm)
                    <x-input-error :messages="$errors->get('icon')" />
                @endif
            </div>

            <div>
                <x-input-label for="create-menu-permission" value="Permission untuk menampilkan menu" />
                <x-text-input id="create-menu-permission" name="permission_name" type="text" :value="$isThisForm ? old('permission_name') : null" />
                @if ($isThisForm)
                    <x-input-error :messages="$errors->get('permission_name')" />
                @endif
            </div>

            <div>
                <x-input-label for="create-menu-sort" value="Urutan" />
                <x-text-input id="create-menu-sort" name="sort_order" type="number" :value="$isThisForm ? old('sort_order', 0) : 0" />
                @if ($isThisForm)
                    <x-input-error :messages="$errors->get('sort_order')" />
                @endif
            </div>

            <x-toggle name="is_active" label="Aktif" hint="Tampilkan menu ini di sidebar" :checked="true" />
        </x-form-modal>
    @endcan

    {{-- Modal: Edit Menu (satu per baris, parent exclude diri sendiri) --}}
    @can('master-menu-sidebar.edit')
        @foreach ($menus as $menu)
            @php $formName = 'menu-edit-' . $menu->id; $isThisForm = old('_form_id') === $formName; @endphp
            <x-form-modal
                :name="$formName"
                :action="route('master-menu-sidebar.update', $menu->id)"
                method="PUT"
                title="Edit Menu Sidebar"
                :description="$menu->name"
                submitLabel="Update"
            >
                <div>
                    <x-input-label for="edit-menu-parent-{{ $menu->id }}" value="Menu Induk (opsional)" />
                    <select id="edit-menu-parent-{{ $menu->id }}" name="parent_id" class="select select-bordered w-full">
                        <option value="" @selected(($isThisForm ? old('parent_id') : $menu->parent_id) === null)>-- Tanpa induk --</option>
                        @foreach ($parents as $parent)
                            @if ($parent->id !== $menu->id)
                                <option value="{{ $parent->id }}" @selected((string) ($isThisForm ? old('parent_id') : $menu->parent_id) === (string) $parent->id)>{{ $parent->name }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <div>
                    <x-input-label for="edit-menu-name-{{ $menu->id }}" value="Nama Menu" />
                    <x-text-input id="edit-menu-name-{{ $menu->id }}" name="name" type="text" :value="$isThisForm ? old('name') : $menu->name" required />
                    @if ($isThisForm)
                        <x-input-error :messages="$errors->get('name')" />
                    @endif
                </div>

                <div>
                    <x-input-label for="edit-menu-route-{{ $menu->id }}" value="Nama Route" />
                    <x-text-input id="edit-menu-route-{{ $menu->id }}" name="route" type="text" :value="$isThisForm ? old('route') : $menu->route" />
                    @if ($isThisForm)
                        <x-input-error :messages="$errors->get('route')" />
                    @endif
                </div>

                <div>
                    <x-input-label for="edit-menu-icon-{{ $menu->id }}" value="Icon" />
                    <x-text-input id="edit-menu-icon-{{ $menu->id }}" name="icon" type="text" :value="$isThisForm ? old('icon') : $menu->icon" />
                    @if ($isThisForm)
                        <x-input-error :messages="$errors->get('icon')" />
                    @endif
                </div>

                <div>
                    <x-input-label for="edit-menu-permission-{{ $menu->id }}" value="Permission untuk menampilkan menu" />
                    <x-text-input id="edit-menu-permission-{{ $menu->id }}" name="permission_name" type="text" :value="$isThisForm ? old('permission_name') : $menu->permission_name" />
                    @if ($isThisForm)
                        <x-input-error :messages="$errors->get('permission_name')" />
                    @endif
                </div>

                <div>
                    <x-input-label for="edit-menu-sort-{{ $menu->id }}" value="Urutan" />
                    <x-text-input id="edit-menu-sort-{{ $menu->id }}" name="sort_order" type="number" :value="$isThisForm ? old('sort_order') : $menu->sort_order" />
                    @if ($isThisForm)
                        <x-input-error :messages="$errors->get('sort_order')" />
                    @endif
                </div>

                <x-toggle
                    name="is_active"
                    label="Aktif"
                    hint="Tampilkan menu ini di sidebar"
                    :checked="$isThisForm ? old('is_active') : $menu->is_active"
                />
            </x-form-modal>
        @endforeach
    @endcan
    @endpush
</x-app-layout>
