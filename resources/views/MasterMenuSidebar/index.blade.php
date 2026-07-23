<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4 flex-wrap">
            <div class="flex items-center gap-2">
                <x-menu-icon icon="master-menu-sidebar" class="w-6 h-6 text-accent" />
                <h2 class="font-semibold text-xl text-base-content leading-tight">Master Menu Sidebar</h2>
            </div>
            @can('master-menu-sidebar.create')
                <a href="{{ route('master-menu-sidebar.create') }}" class="btn btn-primary btn-sm gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                    Tambah Menu
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="space-y-4">
        <div class="flex items-center justify-between gap-4 flex-wrap">
            <x-search-form placeholder="Cari menu" />
            <p class="text-sm text-base-content/50">{{ count($menus) }} menu</p>
        </div>

        <x-card :padded="false">
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr class="text-xs uppercase text-base-content/50">
                            <th>Nama Menu</th>
                            <th>Route</th>
                            <th>Permission</th>
                            <th>Urutan</th>
                            <th>Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($menus as $menu)
                            <tr class="stagger-item animate-fade-in-up hover:bg-base-200/60">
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
                                            <a href="{{ route('master-menu-sidebar.edit', $menu->id) }}" class="btn btn-ghost btn-xs text-primary hover:bg-primary/10">Edit</a>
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
</x-app-layout>
