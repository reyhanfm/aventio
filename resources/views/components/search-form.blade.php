@props([
    'placeholder' => 'Cari...',
    'name' => 'search',
])

<form method="GET" class="w-full sm:w-72">
    <div class="group relative">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
             class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-base-content/35 transition-colors group-focus-within:text-primary">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
        <input
            type="text"
            name="{{ $name }}"
            value="{{ request($name) }}"
            placeholder="{{ $placeholder }}"
            class="w-full h-10 rounded-full border-0 bg-base-200/70 pl-10 {{ request($name) ? 'pr-9' : 'pr-4' }} text-sm text-base-content placeholder:text-base-content/40 outline-none ring-1 ring-transparent transition-all focus:bg-base-100 focus:ring-2 focus:ring-primary/40"
        />
        @if (request($name))
            <a
                href="{{ url()->current() }}"
                class="absolute right-3 top-1/2 -translate-y-1/2 flex items-center justify-center text-base-content/35 hover:text-error transition-colors"
                aria-label="Bersihkan pencarian"
            >
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="w-3.5 h-3.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </a>
        @endif
    </div>
</form>
