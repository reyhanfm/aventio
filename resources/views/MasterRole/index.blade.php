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
                    class="inline-flex items-center gap-1.5 rounded-full bg-primary pl-3.5 pr-4 py-2 text-sm font-semibold text-primary-content shadow-lg shadow-primary/30 transition-all hover:-translate-y-0.5 hover:shadow-xl hover:shadow-primary/40 active:translate-y-0"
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
                                            <x-icon-action-button
                                                color="info"
                                                tip="Permission"
                                                x-data
                                                x-on:click="$dispatch('open-modal', 'role-permission-{{ $role->id }}')"
                                            >
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                                                </svg>
                                            </x-icon-action-button>
                                            <x-icon-action-button
                                                color="primary"
                                                tip="Edit"
                                                x-data
                                                x-on:click="$dispatch('open-modal', 'role-edit-{{ $role->id }}')"
                                            >
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                                </svg>
                                            </x-icon-action-button>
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

    @push('modals')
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

    {{-- Modal: Permission Role (satu per baris, tidak lagi pindah halaman) --}}
    @can('master-role.edit')
        @foreach ($roles as $role)
            <x-modal name="role-permission-{{ $role->id }}" maxWidth="lg">
                <form
                    method="POST"
                    action="{{ route('master-role.permissions.sync', $role->id) }}"
                    x-data="{
                        selected: @js(array_map('strval', $assignedPermissionIdsByRole[$role->id] ?? [])),
                        all: @js(collect($permissions)->pluck('id')->map(fn ($id) => (string) $id)->values()),
                        toggleAll(check) { this.selected = check ? [...this.all] : []; },
                    }"
                    class="flex flex-col max-h-[85vh]"
                >
                    @csrf
                    @method('PUT')

                    <div class="flex items-start justify-between gap-4 px-6 py-5 border-b border-base-300/60">
                        <div class="min-w-0 flex items-center gap-3">
                            <span class="w-10 h-10 rounded-xl bg-info/10 flex items-center justify-center shrink-0">
                                <x-menu-icon icon="master-permission" class="w-5 h-5 text-info" />
                            </span>
                            <div class="min-w-0">
                                <h3 class="text-lg font-semibold text-base-content leading-tight">Permission Role</h3>
                                <p class="text-sm text-base-content/50 mt-1 truncate">{{ $role->name }}</p>
                            </div>
                        </div>
                        <button type="button" class="btn btn-ghost btn-sm btn-circle shrink-0" x-on:click="show = false" aria-label="Tutup">✕</button>
                    </div>

                    <div class="px-6 py-5 space-y-4 overflow-y-auto">
                        <div class="flex items-center justify-between flex-wrap gap-2">
                            <p class="text-sm text-base-content/60">
                                <span class="font-medium text-base-content/80" x-text="selected.length"></span> dari {{ count($permissions) }} permission dipilih
                            </p>
                            <div class="flex gap-2">
                                <button
                                    type="button"
                                    class="rounded-full px-3 py-1.5 text-xs font-semibold bg-gray-100 text-gray-600 hover:bg-gray-200 transition-colors"
                                    x-on:click="toggleAll(true)"
                                >Pilih Semua</button>
                                <button
                                    type="button"
                                    class="rounded-full px-3 py-1.5 text-xs font-semibold bg-gray-100 text-gray-600 hover:bg-gray-200 transition-colors"
                                    x-on:click="toggleAll(false)"
                                >Hapus Semua</button>
                            </div>
                        </div>

                        @if (count($permissions) === 0)
                            <x-empty-state title="Belum ada permission" description="Buat permission terlebih dahulu di menu Master Permission." />
                        @else
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                @foreach ($permissions as $permission)
                                    <label
                                        class="flex items-center gap-3 rounded-xl border px-4 py-2.5 cursor-pointer transition-colors"
                                        :class="selected.includes('{{ $permission->id }}') ? 'bg-info/10 border-info/40' : 'bg-base-200/40 border-transparent hover:border-base-300'"
                                    >
                                        <input
                                            type="checkbox"
                                            name="permission_ids[]"
                                            value="{{ $permission->id }}"
                                            x-model="selected"
                                            class="checkbox checkbox-sm checkbox-info"
                                        >
                                        <span class="text-sm font-mono truncate">{{ $permission->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="flex justify-end gap-2.5 px-6 py-4 border-t border-base-300/60 bg-base-200/40">
                        <button
                            type="button"
                            class="inline-flex items-center justify-center rounded-full px-5 py-2.5 text-sm font-semibold bg-gray-100 text-gray-600 hover:bg-gray-200 transition-colors"
                            x-on:click="show = false"
                        >Batal</button>
                        <x-primary-button>Simpan Permission</x-primary-button>
                    </div>
                </form>
            </x-modal>
        @endforeach
    @endcan
    @endpush
</x-app-layout>
