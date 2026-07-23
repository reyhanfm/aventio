{{--
    Tombol aksi berbentuk ikon bulat untuk baris tabel (Edit, Permission, dll).
    Konsisten dipakai di semua halaman master, menggantikan tombol teks
    btn-ghost polos yang kurang terasa modern.

    Props:
    - color   'primary' | 'error' | 'info' | 'warning' (default 'primary')
    - tip     label tooltip yang muncul saat hover, contoh: 'Edit'
    - tag     'button' (default) atau 'a' untuk render sebagai link
    - href    wajib diisi jika tag='a'
--}}
@props([
    'color' => 'primary',
    'tip' => null,
    'tag' => 'button',
    'href' => null,
])

@php
    $colors = [
        'primary' => 'text-primary bg-primary/10 hover:bg-primary/20',
        'error'   => 'text-error bg-error/10 hover:bg-error/20',
        'info'    => 'text-info bg-info/10 hover:bg-info/20',
        'warning' => 'text-warning bg-warning/10 hover:bg-warning/20',
    ];
    $colorClass = $colors[$color] ?? $colors['primary'];
    $baseClass = "inline-flex w-8 h-8 items-center justify-center rounded-lg transition-colors duration-150 shrink-0 $colorClass";
@endphp

@if ($tag === 'a')
    <a
        href="{{ $href }}"
        {{ $attributes->merge(['class' => $baseClass]) }}
        @if ($tip) title="{{ $tip }}" aria-label="{{ $tip }}" @endif
    >
        {{ $slot }}
    </a>
@else
    <button
        type="button"
        {{ $attributes->merge(['class' => $baseClass]) }}
        @if ($tip) title="{{ $tip }}" aria-label="{{ $tip }}" @endif
    >
        {{ $slot }}
    </button>
@endif
