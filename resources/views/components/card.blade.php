@props([
    'padded' => true,
])

<div {{ $attributes->merge(['class' => 'bg-base-100 border border-base-300/60 rounded-2xl shadow-sm ' . ($padded ? 'p-6' : '')]) }}>
    {{ $slot }}
</div>
