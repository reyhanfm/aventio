@props(['loading' => false])

<button
    {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center gap-2 rounded-full bg-primary px-5 py-2.5 text-sm font-semibold text-primary-content shadow-lg shadow-primary/30 transition-all hover:-translate-y-0.5 hover:shadow-xl hover:shadow-primary/40 active:translate-y-0 disabled:opacity-60 disabled:pointer-events-none disabled:translate-y-0']) }}
    @if ($loading) x-bind:disabled="loading" @endif
>
    @if ($loading)
        <span x-show="loading" class="loading loading-spinner loading-xs"></span>
    @endif
    {{ $slot }}
</button>
