@props([
    'placeholder' => 'Cari...',
    'name' => 'search',
])

<form method="GET" class="w-full sm:w-72">
    <label class="input input-bordered flex items-center gap-2 w-full">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4 text-base-content/40 shrink-0">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
        <input type="text" name="{{ $name }}" value="{{ request($name) }}" placeholder="{{ $placeholder }}" class="grow" />
        @if (request($name))
            <a href="{{ url()->current() }}" class="text-base-content/40 hover:text-error" aria-label="Bersihkan pencarian">✕</a>
        @endif
    </label>
</form>
