{{--
    Modal form generik & reusable untuk create/update di modul manapun.
    Dibangun di atas <x-modal> yang sudah ada, tanpa AJAX — form submit biasa
    (POST/PUT) supaya validasi server-side Laravel tetap jadi satu-satunya
    source of truth dan tetap berfungsi walau JS gagal load (modal saja yang
    butuh Alpine untuk tampil/sembunyi, sama seperti x-confirm-modal).

    Auto re-open saat validasi gagal:
    Setiap instance modal punya hidden input `_form_id` unik (nilai = prop
    `name`). Saat validasi gagal, Laravel redirect back() + old input secara
    otomatis (withInput() bawaan ValidatesRequests). Kita baca old('_form_id')
    untuk tahu modal MANA yang harus terbuka kembali dengan error-nya —
    penting karena dalam satu index bisa ada banyak modal (1 create + N edit
    per baris tabel).

    Props:
    - name          (wajib) id unik modal, dipakai juga sebagai open-modal target
                     dan penanda _form_id. Contoh: 'user-create', 'user-edit-3'.
    - action         (wajib) URL tujuan submit form.
    - method         'POST' (default) atau 'PUT'/'PATCH' untuk update.
    - title          (wajib) judul modal.
    - description    subjudul opsional di bawah judul.
    - submitLabel    label tombol submit, default 'Simpan'.
    - maxWidth       diteruskan ke <x-modal> (sm|md|lg|xl|2xl), default 'lg'.

    Slot: isi field-field form spesifik modul (label, input, error, dst).

    Contoh pakai:
        <x-form-modal name="user-create" :action="route('master-user.store')" title="Tambah User">
            <div>
                <x-input-label for="name" value="Nama" />
                <x-text-input id="name" name="name" :value="old('name')" required />
                <x-input-error :messages="$errors->get('name')" />
            </div>
        </x-form-modal>
--}}
@props([
    'name',
    'action',
    'method' => 'POST',
    'title',
    'description' => null,
    'submitLabel' => 'Simpan',
    'maxWidth' => 'lg',
])

@php
    $shouldReopen = old('_form_id') === $name && $errors->any();
@endphp

<x-modal :name="$name" :show="$shouldReopen" :maxWidth="$maxWidth" focusable>
    <form method="POST" action="{{ $action }}" class="flex flex-col max-h-[85vh]">
        @csrf
        @if (strtoupper($method) !== 'POST')
            @method($method)
        @endif
        <input type="hidden" name="_form_id" value="{{ $name }}">

        <div class="flex items-start justify-between gap-4 px-6 py-5 border-b border-base-300/60">
            <div class="min-w-0">
                <h3 class="text-lg font-semibold text-base-content leading-tight">{{ $title }}</h3>
                @if ($description)
                    <p class="text-sm text-base-content/50 mt-1">{{ $description }}</p>
                @endif
            </div>
            <button
                type="button"
                class="btn btn-ghost btn-sm btn-circle shrink-0"
                x-on:click="show = false"
                aria-label="Tutup"
            >✕</button>
        </div>

        <div class="px-6 py-5 space-y-5 overflow-y-auto">
            {{ $slot }}
        </div>

        <div class="flex justify-end gap-2.5 px-6 py-4 border-t border-base-300/60 bg-base-200/40">
            <button
                type="button"
                class="inline-flex items-center justify-center rounded-full px-5 py-2.5 text-sm font-semibold bg-gray-100 text-gray-600 hover:bg-gray-200 transition-colors"
                x-on:click="show = false"
            >Batal</button>
            <x-primary-button>{{ $submitLabel }}</x-primary-button>
        </div>
    </form>
</x-modal>
