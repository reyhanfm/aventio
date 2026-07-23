@props(['loading' => false])

<button
    {{ $attributes->merge(['type' => 'submit', 'class' => 'btn btn-primary gap-2']) }}
    @if ($loading) x-bind:disabled="loading" @endif
>
    @if ($loading)
        <span x-show="loading" class="loading loading-spinner loading-xs"></span>
    @endif
    {{ $slot }}
</button>
