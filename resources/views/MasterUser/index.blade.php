<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4 flex-wrap">
            <div class="flex items-center gap-3">
                <span class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center shrink-0">
                    <x-menu-icon icon="master-user" class="w-5 h-5 text-primary" />
                </span>
                <div>
                    <h2 class="font-semibold text-xl text-base-content leading-tight">Master User</h2>
                    <p class="text-sm text-base-content/50 mt-0.5">Kelola akun pengguna yang dapat mengakses sistem.</p>
                </div>
            </div>
            @can('master-user.create')
                <button
                    type="button"
                    class="inline-flex items-center gap-1.5 rounded-full bg-primary pl-3.5 pr-4 py-2 text-sm font-semibold text-primary-content shadow-lg shadow-primary/30 transition-all hover:-translate-y-0.5 hover:shadow-xl hover:shadow-primary/40 active:translate-y-0"
                    x-data
                    x-on:click="$dispatch('open-modal', 'user-create')"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                    Tambah User
                </button>
            @endcan
        </div>
    </x-slot>

    <div class="space-y-4">
        <div class="flex items-center justify-between gap-4 flex-wrap">
            <x-search-form placeholder="Cari nama / username" />
            <p class="text-sm text-base-content/50">
                <span class="font-medium text-base-content/70">{{ count($users) }}</span> pengguna
            </p>
        </div>

        <x-card :padded="false">
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr class="text-xs font-semibold uppercase tracking-wide text-base-content/40 border-base-300/60">
                            <th class="py-3">Nama</th>
                            <th>Username</th>
                            <th>Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr class="stagger-item animate-fade-in-up hover:bg-base-200/50 border-base-300/60">
                                <td>
                                    <div class="flex items-center gap-3">
                                        <span class="w-9 h-9 rounded-full bg-primary/10 text-primary flex items-center justify-center text-sm font-semibold shrink-0">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </span>
                                        <span class="font-medium text-base-content">{{ $user->name }}</span>
                                    </div>
                                </td>
                                <td class="text-base-content/60 font-mono text-sm">{{ $user->username }}</td>
                                <td><x-status-badge :active="$user->is_active" /></td>
                                <td class="text-right">
                                    <div class="flex justify-end gap-1">
                                        @can('master-user.edit')
                                            <x-icon-action-button
                                                color="primary"
                                                tip="Edit"
                                                x-data
                                                x-on:click="$dispatch('open-modal', 'user-edit-{{ $user->id }}')"
                                            >
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                                </svg>
                                            </x-icon-action-button>
                                        @endcan
                                        @can('master-user.delete')
                                            <x-delete-button
                                                :action="route('master-user.destroy', $user->id)"
                                                :id="'delete-user-' . $user->id"
                                                title="Hapus user ini?"
                                                :message="'Akun ' . $user->name . ' akan dihapus permanen dan tidak dapat dikembalikan.'"
                                            >Hapus</x-delete-button>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">
                                    <x-empty-state title="Belum ada user" description="Tambahkan user pertama untuk mulai mengelola akses sistem." />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>
    </div>

    @push('modals')
    {{-- Modal: Tambah User --}}
    @can('master-user.create')
        <x-form-modal
            name="user-create"
            :action="route('master-user.store')"
            title="Tambah User"
            description="Buat akun baru untuk mengakses sistem."
            submitLabel="Simpan"
        >
            <div>
                <x-input-label for="create-name" value="Nama" />
                <x-text-input id="create-name" name="name" type="text" :value="old('_form_id') === 'user-create' ? old('name') : null" required autofocus />
                @if (old('_form_id') === 'user-create')
                    <x-input-error :messages="$errors->get('name')" />
                @endif
            </div>

            <div>
                <x-input-label for="create-username" value="Username" />
                <x-text-input id="create-username" name="username" type="text" :value="old('_form_id') === 'user-create' ? old('username') : null" required />
                @if (old('_form_id') === 'user-create')
                    <x-input-error :messages="$errors->get('username')" />
                @endif
            </div>

            <div>
                <x-input-label for="create-password" value="Password" />
                <x-text-input id="create-password" name="password" type="password" required />
                @if (old('_form_id') === 'user-create')
                    <x-input-error :messages="$errors->get('password')" />
                @endif
            </div>

            <x-toggle name="is_active" label="Aktif" hint="User dapat login jika aktif" :checked="true" />
        </x-form-modal>
    @endcan

    {{-- Modal: Edit User (satu per baris, data terisi otomatis) --}}
    @can('master-user.edit')
        @foreach ($users as $user)
            <x-form-modal
                name="user-edit-{{ $user->id }}"
                :action="route('master-user.update', $user->id)"
                method="PUT"
                title="Edit User"
                :description="$user->name"
                submitLabel="Update"
            >
                <div>
                    <x-input-label for="edit-name-{{ $user->id }}" value="Nama" />
                    <x-text-input id="edit-name-{{ $user->id }}" name="name" type="text" :value="old('_form_id') === 'user-edit-' . $user->id ? old('name') : $user->name" required />
                    @if (old('_form_id') === 'user-edit-' . $user->id)
                        <x-input-error :messages="$errors->get('name')" />
                    @endif
                </div>

                <div>
                    <x-input-label for="edit-username-{{ $user->id }}" value="Username" />
                    <x-text-input id="edit-username-{{ $user->id }}" name="username" type="text" :value="old('_form_id') === 'user-edit-' . $user->id ? old('username') : $user->username" required />
                    @if (old('_form_id') === 'user-edit-' . $user->id)
                        <x-input-error :messages="$errors->get('username')" />
                    @endif
                </div>

                <div>
                    <x-input-label for="edit-password-{{ $user->id }}" value="Password baru (kosongkan jika tidak diubah)" />
                    <x-text-input id="edit-password-{{ $user->id }}" name="password" type="password" />
                    @if (old('_form_id') === 'user-edit-' . $user->id)
                        <x-input-error :messages="$errors->get('password')" />
                    @endif
                </div>

                <x-toggle
                    name="is_active"
                    label="Aktif"
                    hint="User dapat login jika aktif"
                    :checked="old('_form_id') === 'user-edit-' . $user->id ? old('is_active') : $user->is_active"
                />
            </x-form-modal>
        @endforeach
    @endcan
    @endpush
</x-app-layout>
