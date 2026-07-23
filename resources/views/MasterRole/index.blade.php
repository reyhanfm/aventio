<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Master Role</h2></x-slot>
    <div class="py-6"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
        @if (session('success'))<div class="bg-green-100 text-green-800 px-4 py-2 rounded">{{ session('success') }}</div>@endif
        <div class="flex justify-between items-center">
            <form method="GET" class="flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari role" class="border-gray-300 rounded-md">
                <button class="bg-gray-600 text-white px-3 py-1.5 rounded-md">Cari</button>
            </form>
            @can('master-role.create')
                <a href="{{ route('master-role.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md">+ Tambah Role</a>
            @endcan
        </div>
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50"><tr>
                    <th class="px-4 py-2 text-left text-xs text-gray-500">Nama Role</th>
                    <th class="px-4 py-2 text-left text-xs text-gray-500">Jumlah User</th>
                    <th class="px-4 py-2 text-right text-xs text-gray-500">Aksi</th>
                </tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($roles as $role)
                        <tr>
                            <td class="px-4 py-2">{{ $role->name }}</td>
                            <td class="px-4 py-2">{{ $role->total_user }}</td>
                            <td class="px-4 py-2 text-right space-x-2">
                                @can('master-role.edit')
                                    <a href="{{ route('master-role.permissions', $role->id) }}" class="text-blue-600">Permission</a>
                                    <a href="{{ route('master-role.edit', $role->id) }}" class="text-indigo-600">Edit</a>
                                @endcan
                                @can('master-role.delete')
                                    <form action="{{ route('master-role.destroy', $role->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus role ini?')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600">Hapus</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-4 py-6 text-center text-gray-400">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div></div>
</x-app-layout>
