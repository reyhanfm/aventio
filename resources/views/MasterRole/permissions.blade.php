<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <span class="w-10 h-10 rounded-xl bg-secondary/10 flex items-center justify-center shrink-0">
                <x-menu-icon icon="master-permission" class="w-5 h-5 text-secondary" />
            </span>
            <div>
                <h2 class="font-semibold text-xl text-base-content leading-tight">Permission Role</h2>
                <p class="text-sm text-base-content/50 mt-0.5">Atur permission untuk role <span class="font-medium text-base-content/70">{{ $role->name }}</span></p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto">
        <x-card>
            <form
                method="POST"
                action="{{ route('master-role.permissions.sync', $role->id) }}"
                x-data="{
                    selected: @js(array_map('strval', $assignedPermissionIds)),
                    all: @js(collect($permissions)->pluck('id')->map(fn ($id) => (string) $id)->values()),
                    toggleAll(check) { this.selected = check ? [...this.all] : []; },
                }"
                class="space-y-5"
            >
                @csrf
                @method('PUT')

                <div class="flex items-center justify-between flex-wrap gap-2 pb-4 border-b border-base-300/60">
                    <p class="text-sm text-base-content/60">
                        <span x-text="selected.length"></span> dari {{ count($permissions) }} permission dipilih
                    </p>
                    <div class="flex gap-2">
                        <button type="button" class="btn btn-ghost btn-xs" x-on:click="toggleAll(true)">Pilih Semua</button>
                        <button type="button" class="btn btn-ghost btn-xs" x-on:click="toggleAll(false)">Hapus Semua</button>
                    </div>
                </div>

                @if (count($permissions) === 0)
                    <x-empty-state title="Belum ada permission" description="Buat permission terlebih dahulu di menu Master Permission." />
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        @foreach ($permissions as $permission)
                            <label class="flex items-center gap-3 rounded-xl border border-base-300/60 px-4 py-2.5 cursor-pointer hover:border-secondary/50 transition-colors"
                                   :class="selected.includes({{ $permission->id }}) ? 'bg-secondary/5 border-secondary/40' : ''">
                                <input
                                    type="checkbox"
                                    name="permission_ids[]"
                                    value="{{ $permission->id }}"
                                    x-model="selected"
                                    class="checkbox checkbox-sm checkbox-secondary"
                                >
                                <span class="text-sm font-mono">{{ $permission->name }}</span>
                            </label>
                        @endforeach
                    </div>
                @endif

                <div class="flex justify-end gap-2 pt-2">
                    <a href="{{ route('master-role.index') }}" class="btn btn-ghost">Batal</a>
                    <x-primary-button>Simpan Permission</x-primary-button>
                </div>
            </form>
        </x-card>
    </div>
</x-app-layout>
