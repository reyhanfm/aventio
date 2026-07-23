<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4 flex-wrap">
            <div class="flex items-center gap-3">
                <span class="w-10 h-10 rounded-xl bg-secondary/10 flex items-center justify-center shrink-0">
                    <x-menu-icon icon="master-permission" class="w-5 h-5 text-secondary" />
                </span>
                <div>
                    <h2 class="font-semibold text-xl text-base-content leading-tight">Master Permission</h2>
                    <p class="text-sm text-base-content/50 mt-0.5">Daftar hak akses granular yang bisa dipasang ke role.</p>
                </div>
            </div>
            @can('master-permission.create')
                <button
                    type="button"
                    class="inline-flex items-center gap-1.5 rounded-full bg-primary pl-3.5 pr-4 py-2 text-sm font-semibold text-primary-content shadow-lg shadow-primary/30 transition-all hover:-translate-y-0.5 hover:shadow-xl hover:shadow-primary/40 active:translate-y-0"
                    x-data
                    x-on:click="$dispatch('open-modal', 'permission-create')"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                    Tambah Permission
                </button>
            @endcan
        </div>
    </x-slot>

    <div class="space-y-4">
        <div class="flex items-center justify-between gap-4 flex-wrap">
            <x-search-form placeholder="Cari permission" />
            <p class="text-sm text-base-content/50">
                <span class="font-medium text-base-content/70">{{ count($permissions) }}</span> permission
            </p>
        </div>

        <x-card :padded="false">
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr class="text-xs font-semibold uppercase tracking-wide text-base-content/40 border-base-300/60">
                            <th class="py-3">Nama Permission</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($permissions as $permission)
                            <tr class="stagger-item animate-fade-in-up hover:bg-base-200/50 border-base-300/60">
                                <td>
                                    <span class="badge badge-ghost bg-secondary/10 text-secondary border-secondary/20 font-mono text-xs font-normal py-3">{{ $permission->name }}</span>
                                </td>
                                <td class="text-right">
                                    <div class="flex justify-end gap-1">
                                        @can('master-permission.edit')
                                            <x-icon-action-button
                                                color="primary"
                                                tip="Edit"
                                                x-data
                                                x-on:click="$dispatch('open-modal', 'permission-edit-{{ $permission->id }}')"
                                            >
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                                </svg>
                                            </x-icon-action-button>
                                        @endcan
                                        @can('master-permission.delete')
                                            <x-delete-button
                                                :action="route('master-permission.destroy', $permission->id)"
                                                :id="'delete-permission-' . $permission->id"
                                                title="Hapus permission ini?"
                                                :message="'Permission ' . $permission->name . ' akan dihapus dan otomatis lepas dari semua role yang memilikinya.'"
                                            >Hapus</x-delete-button>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2">
                                    <x-empty-state title="Belum ada permission" description="Tambahkan permission untuk mengatur hak akses granular." />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>
    </div>

    @push('modals')
    {{-- Modal: Tambah Permission --}}
    @can('master-permission.create')
        <x-form-modal
            name="permission-create"
            :action="route('master-permission.store')"
            title="Tambah Permission"
            description="Contoh format: module-name.action"
            submitLabel="Simpan"
            maxWidth="md"
        >
            <div>
                <x-input-label for="create-permission-name" value="Nama Permission" />
                <x-text-input id="create-permission-name" name="name" type="text" :value="old('_form_id') === 'permission-create' ? old('name') : null" required autofocus placeholder="master-user.view" />
                @if (old('_form_id') === 'permission-create')
                    <x-input-error :messages="$errors->get('name')" />
                @endif
            </div>
        </x-form-modal>
    @endcan

    {{-- Modal: Edit Permission (satu per baris) --}}
    @can('master-permission.edit')
        @foreach ($permissions as $permission)
            <x-form-modal
                name="permission-edit-{{ $permission->id }}"
                :action="route('master-permission.update', $permission->id)"
                method="PUT"
                title="Edit Permission"
                :description="$permission->name"
                submitLabel="Update"
                maxWidth="md"
            >
                <div>
                    <x-input-label for="edit-permission-name-{{ $permission->id }}" value="Nama Permission" />
                    <x-text-input id="edit-permission-name-{{ $permission->id }}" name="name" type="text" :value="old('_form_id') === 'permission-edit-' . $permission->id ? old('name') : $permission->name" required />
                    @if (old('_form_id') === 'permission-edit-' . $permission->id)
                        <x-input-error :messages="$errors->get('name')" />
                    @endif
                </div>
            </x-form-modal>
        @endforeach
    @endcan
    @endpush
</x-app-layout>
