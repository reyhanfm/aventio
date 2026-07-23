<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4 flex-wrap">
            <div class="flex items-center gap-3">
                <span class="w-10 h-10 rounded-xl bg-info/10 flex items-center justify-center shrink-0">
                    <x-menu-icon icon="master-role" class="w-5 h-5 text-info" />
                </span>
                <div>
                    <h2 class="font-semibold text-xl text-base-content leading-tight">Master Role</h2>
                    <p class="text-sm text-base-content/50 mt-0.5">Kelompokkan hak akses user ke dalam role.</p>
                </div>
            </div>
            @can('master-role.create')
                <button
                    type="button"
                    class="btn btn-primary btn-sm gap-2 shadow-sm"
                    x-data
                    x-on:click="$dispatch('open-modal', 'role-create')"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                    Tambah Role
                </button>
            @endcan
        </div>
    </x-slot>

    <div class="space-y-4">
        <div class="flex items-center justify-between gap-4 flex-wrap">
            <x-search-form placeholder="Cari role" />
            <p class="text-sm text-base-content/50">
                <span class="font-medium text-base-content/70">{{ count($roles) }}</span> role
            </p>
        </div>

        <x-card :padded="false">
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr class="text-xs font-semibold uppercase tracking-wide text-base-content/40 border-base-300/60">
                            <th class="py-3">Nama Role</th>
                            <th>Jumlah User</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($roles as $role)
                            <tr class="stagger-item animate-fade-in-up hover:bg-base-200/50 border-base-300/60">
                                <td>
                                    <div class="flex items-center gap-3">
                                        <span class="w-9 h-9 rounded-full bg-info/10 text-info flex items-center justify-center shrink-0">
                                            <x-menu-icon icon="master-role" class="w-4 h-4" />
                                        </span>
                                        <span class="font-medium text-base-content">{{ $role->name }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge badge-ghost bg-base-200">{{ $role->total_user }} user</span>
                                </td>
                                <td class="text-right">
                                    <div class="flex justify-end gap-1">
                                        @can('master-role.edit')
                                            <a href="{{ route('master-role.permissions', $role->id) }}" class="btn btn-ghost btn-xs text-info hover:bg-info/10">Permission</a>
                                            <button
                                                type="button"
                                                class="btn btn-ghost btn-xs text-primary hover:bg-primary/10"
                                                x-data
                                                x-on:click="$dispatch('open-modal', 'role-edit-{{ $role->id }}')"
                                            >Edit</button>
                                        @endcan
                                        @can('master-role.delete')
                                            <x-delete-button
                                                :action="route('master-role.destroy', $role->id)"
                                                :id="'delete-role-' . $role->id"
                                                title="Hapus role ini?"
                                                :message="'Role ' . $role->name . ' akan dihapus dan tidak bisa dikembalikan. User dengan role ini akan kehilangan aksesnya.'"
                                            >Hapus</x-delete-button>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3">
                                    <x-empty-state title="Belum ada role" description="Buat role untuk mengelompokkan hak akses user." />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>
    </div>

    {{-- Modal: Tambah Role --}}
    @can('master-role.create')
        <x-form-modal
            name="role-create"
            :action="route('master-role.store')"
            title="Tambah Role"
            description="Buat role baru untuk mengelompokkan hak akses."
            submitLabel="Simpan"
            maxWidth="md"
        >
            <div>
                <x-input-label for="create-role-name" value="Nama Role" />
                <x-text-input id="create-role-name" name="name" type="text" :value="old('_form_id') === 'role-create' ? old('name') : null" required autofocus />
                @if (old('_form_id') === 'role-create')
                    <x-input-error :messages="$errors->get('name')" />
                @endif
            </div>
        </x-form-modal>
    @endcan

    {{-- Modal: Edit Role (satu per baris) --}}
    @can('master-role.edit')
        @foreach ($roles as $role)
            <x-form-modal
                name="role-edit-{{ $role->id }}"
                :action="route('master-role.update', $role->id)"
                method="PUT"
                title="Edit Role"
                :description="$role->name"
                submitLabel="Update"
                maxWidth="md"
            >
                <div>
                    <x-input-label for="edit-role-name-{{ $role->id }}" value="Nama Role" />
                    <x-text-input id="edit-role-name-{{ $role->id }}" name="name" type="text" :value="old('_form_id') === 'role-edit-' . $role->id ? old('name') : $role->name" required />
                    @if (old('_form_id') === 'role-edit-' . $role->id)
                        <x-input-error :messages="$errors->get('name')" />
                    @endif
                </div>
            </x-form-modal>
        @endforeach
    @endcan
</x-app-layout>
