@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'w-full h-11 rounded-full border-0 bg-base-200/70 px-5 text-sm text-base-content placeholder:text-base-content/40 outline-none ring-1 ring-transparent transition-all focus:bg-base-100 focus:ring-2 focus:ring-primary/40 disabled:opacity-50']) }}>
