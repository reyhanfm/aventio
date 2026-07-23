<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Edit Role</h2></x-slot>
    <div class="py-6"><div class="max-w-xl mx-auto sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('master-role.update', $role->id) }}" class="bg-white shadow rounded-lg p-6 space-y-4">
            @csrf @method('PUT')
            <div>
                <x-input-label for="name" value="Nama Role" />
                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $role->name)" required />
                <x-input-error :messages="$errors->get('name')" class="mt-1" />
            </div>
            <div class="flex justify-end gap-2">
                <a href="{{ route('master-role.index') }}" class="px-4 py-2">Batal</a>
                <x-primary-button>Update</x-primary-button>
            </div>
        </form>
    </div></div>
</x-app-layout>
