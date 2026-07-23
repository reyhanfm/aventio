@props([
    'active' => false,
    'activeLabel' => 'Aktif',
    'inactiveLabel' => 'Nonaktif',
])

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset ' . ($active ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/20' : 'bg-gray-100 text-gray-500 ring-gray-400/20')]) }}>
    <span class="w-1.5 h-1.5 rounded-full {{ $active ? 'bg-emerald-500' : 'bg-gray-400' }}"></span>
    {{ $active ? $activeLabel : $inactiveLabel }}
</span>
