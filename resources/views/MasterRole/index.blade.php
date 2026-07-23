<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4 flex-wrap">
            <div class="flex items-center gap-2">
                <x-menu-icon icon="master-role" class="w-6 h-6 text-info" />
                <h2 class="font-semibold text-xl text-base-content leading-tight">Master Role</h2>
            </div>
            @can('master-role.create')
                <a href="{{ route('master-role.create') }}" class="btn btn-primary btn-sm gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                    Tambah Role
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="space-y-4">
        <div class="flex items-center justify-between gap-4 flex-wrap">
            <x-search-form placeholder="Cari role" />
            <p class="text-sm text-base-content/50">{{ count($roles) }} role</p>
        </div>

        <x-card :padded="false">
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr class="text-xs uppercase text-base-content/50">
                            <th>Nama Role</th>
                            <th>Jumlah User</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($roles as $role)
                            <tr class="stagger-item animate-fade-in-up hover:bg-base-200/60">
                                <td class="font-medium">{{ $role->name }}</td>
                                <td>
                                    <span class="badge badge-ghost bg-base-200">{{ $role->total_user }} user</span>
                                </td>
                                <td class="text-right">
                                    <div class="flex justify-end gap-1">
                                        @can('master-role.edit')
                                            <a href="{{ route('master-role.permissions', $role->id) }}" class="btn btn-ghost btn-xs text-info hover:bg-info/10">Permission</a>
                                            <a href="{{ route('master-role.edit', $role->id) }}" class="btn btn-ghost btn-xs text-primary hover:bg-primary/10">Edit</a>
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
</x-app-layout>
