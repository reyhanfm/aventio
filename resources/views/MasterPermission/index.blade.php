<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4 flex-wrap">
            <div class="flex items-center gap-2">
                <x-menu-icon icon="master-permission" class="w-6 h-6 text-secondary" />
                <h2 class="font-semibold text-xl text-base-content leading-tight">Master Permission</h2>
            </div>
            @can('master-permission.create')
                <a href="{{ route('master-permission.create') }}" class="btn btn-primary btn-sm gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                    Tambah Permission
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="space-y-4">
        <div class="flex items-center justify-between gap-4 flex-wrap">
            <x-search-form placeholder="Cari permission" />
            <p class="text-sm text-base-content/50">{{ count($permissions) }} permission</p>
        </div>

        <x-card :padded="false">
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr class="text-xs uppercase text-base-content/50">
                            <th>Nama Permission</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($permissions as $permission)
                            <tr class="stagger-item animate-fade-in-up hover:bg-base-200/60">
                                <td class="font-mono text-sm">{{ $permission->name }}</td>
                                <td class="text-right">
                                    <div class="flex justify-end gap-1">
                                        @can('master-permission.edit')
                                            <a href="{{ route('master-permission.edit', $permission->id) }}" class="btn btn-ghost btn-xs text-primary hover:bg-primary/10">Edit</a>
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
</x-app-layout>
