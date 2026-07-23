<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4 flex-wrap">
            <div class="flex items-center gap-2">
                <x-menu-icon icon="master-user" class="w-6 h-6 text-primary" />
                <h2 class="font-semibold text-xl text-base-content leading-tight">Master User</h2>
            </div>
            @can('master-user.create')
                <a href="{{ route('master-user.create') }}" class="btn btn-primary btn-sm gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                    Tambah User
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="space-y-4">
        <div class="flex items-center justify-between gap-4 flex-wrap">
            <x-search-form placeholder="Cari nama / username" />
            <p class="text-sm text-base-content/50">{{ count($users) }} pengguna</p>
        </div>

        <x-card :padded="false">
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr class="text-xs uppercase text-base-content/50">
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr class="stagger-item animate-fade-in-up hover:bg-base-200/60">
                                <td class="font-medium">{{ $user->name }}</td>
                                <td class="text-base-content/60">{{ $user->username }}</td>
                                <td><x-status-badge :active="$user->is_active" /></td>
                                <td class="text-right">
                                    <div class="flex justify-end gap-1">
                                        @can('master-user.edit')
                                            <a href="{{ route('master-user.edit', $user->id) }}" class="btn btn-ghost btn-xs text-primary hover:bg-primary/10">Edit</a>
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
</x-app-layout>
