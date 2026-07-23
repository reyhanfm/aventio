@props([
    'type' => 'info', // success | error | warning | info
    'dismissible' => true,
])

@php
    $styles = [
        'success' => ['alert-success bg-success/10 border-success/30 text-success', 'M4.5 12.75l6 6 9-13.5'],
        'error' => ['alert-error bg-error/10 border-error/30 text-error', 'M6 18L18 6M6 6l12 12'],
        'warning' => ['alert-warning bg-warning/10 border-warning/30 text-warning', 'M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z'],
        'info' => ['alert-info bg-info/10 border-info/30 text-info', 'M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z'],
    ][$type] ?? ['alert-info', ''];
@endphp

<div
    x-data="{ show: true }"
    x-show="show"
    x-transition
    {{ $attributes->merge(['class' => "alert {$styles[0]} border items-start gap-3 animate-fade-in-up"]) }}
>
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" class="w-5 h-5 mt-0.5 shrink-0">
        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $styles[1] }}" />
    </svg>
    <div class="text-sm leading-snug">{{ $slot }}</div>
    @if ($dismissible)
        <button type="button" class="btn btn-ghost btn-xs btn-circle ml-auto" x-on:click="show = false" aria-label="Tutup">✕</button>
    @endif
</div>
