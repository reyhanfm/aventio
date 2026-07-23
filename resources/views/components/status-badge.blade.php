@props([
    'active' => false,
    'activeLabel' => 'Aktif',
    'inactiveLabel' => 'Nonaktif',
])

<span {{ $attributes->merge(['class' => 'badge gap-1.5 font-medium ' . ($active ? 'badge-success bg-success/10 text-success border-success/30' : 'badge-ghost bg-base-200 text-base-content/50 border-base-300')]) }}>
    <span class="w-1.5 h-1.5 rounded-full {{ $active ? 'bg-success' : 'bg-base-content/30' }}"></span>
    {{ $active ? $activeLabel : $inactiveLabel }}
</span>
