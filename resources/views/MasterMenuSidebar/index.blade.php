<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Master Menu Sidebar</h2></x-slot>
    <div class="py-6"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
        @if (session('success'))<div class="bg-green-100 text-green-800 px-4 py-2 rounded">{{ session('success') }}</div>@endif
        <div class="flex justify-between items-center">
            <form method="GET" class="flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari menu" class="border-gray-300 rounded-md">
                <button class="bg-gray-600 text-white px-3 py-1.5 rounded-md">Cari</button>
            </form>
            @can('master-menu-sidebar.create')
                <a href="{{ route('master-menu-sidebar.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md">+ Tambah Menu</a>
            @endcan
        </div>
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50"><tr>
                    <th class="px-4 py-2 text-left text-xs text-gray-500">Nama Menu</th>
                    <th class="px-4 py-2 text-left text-xs text-gray-500">Route</th>
                    <th class="px-4 py-2 text-left text-xs text-gray-500">Permission</th>
                    <th class="px-4 py-2 text-left text-xs text-gray-500">Urutan</th>
                    <th class="px-4 py-2 text-left text-xs text-gray-500">Status</th>
                    <th class="px-4 py-2 text-right text-xs text-gray-500">Aksi</th>
                </tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($menus as $menu)
                        <tr>
                            <td class="px-4 py-2">{{ $menu->parent_id ? '— ' : '' }}{{ $menu->name }}</td>
                            <td class="px-4 py-2">{{ $menu->route }}</td>
                            <td class="px-4 py-2">{{ $menu->permission_name }}</td>
                            <td class="px-4 py-2">{{ $menu->sort_order }}</td>
                            <td class="px-4 py-2">{{ $menu->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                            <td class="px-4 py-2 text-right space-x-2">
                                @can('master-menu-sidebar.edit')
                                    <a href="{{ route('master-menu-sidebar.edit', $menu->id) }}" class="text-indigo-600">Edit</a>
                                @endcan
                                @can('master-menu-sidebar.delete')
                                    <form action="{{ route('master-menu-sidebar.destroy', $menu->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus menu ini?')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600">Hapus</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-6 text-center text-gray-400">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div></div>
</x-app-layout>
