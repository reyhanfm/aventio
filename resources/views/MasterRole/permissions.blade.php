<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Permission untuk Role: {{ $role->name }}</h2></x-slot>
    <div class="py-6"><div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('master-role.permissions.sync', $role->id) }}" class="bg-white shadow rounded-lg p-6 space-y-4">
            @csrf @method('PUT')
            <div class="grid grid-cols-2 gap-2">
                @foreach ($permissions as $permission)
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="permission_ids[]" value="{{ $permission->id }}">
                        <span>{{ $permission->name }}</span>
                    </label>
                @endforeach
            </div>
            <div class="flex justify-end gap-2">
                <a href="{{ route('master-role.index') }}" class="px-4 py-2">Batal</a>
                <x-primary-button>Simpan Permission</x-primary-button>
            </div>
        </form>
    </div></div>
</x-app-layout>
