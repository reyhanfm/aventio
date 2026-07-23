@props([
    'name',
    'id' => null,
    'checked' => false,
    'label' => 'Aktif',
    'hint' => null,
])

<label for="{{ $id ?? $name }}" class="flex items-center justify-between gap-4 rounded-xl border border-base-300/60 bg-base-100 px-4 py-3 cursor-pointer hover:border-primary/40 transition-colors">
    <span>
        <span class="block text-sm font-medium text-base-content">{{ $label }}</span>
        @if ($hint)
            <span class="block text-xs text-base-content/50">{{ $hint }}</span>
        @endif
    </span>
    <input
        type="checkbox"
        id="{{ $id ?? $name }}"
        name="{{ $name }}"
        value="1"
        @checked($checked)
        {{ $attributes->merge(['class' => 'toggle toggle-success']) }}
    >
</label>
