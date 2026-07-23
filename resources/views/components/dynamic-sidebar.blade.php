{{--
    Sertakan komponen ini di resources/views/layouts/app.blade.php dengan:
    <x-dynamic-sidebar />
--}}
@php
    $menuRepository = app(\App\Repositories\Interfaces\MasterMenuSidebarRepositoryInterface::class);
    $menus = $menuRepository->activeForUser(auth()->user());
    $parentMenus = collect($menus)->whereNull('parent_id')->sortBy('sort_order');
    $childMenus = collect($menus)->whereNotNull('parent_id')->groupBy('parent_id');
@endphp

<nav class="space-y-1">
    <a
        href="{{ route('dashboard') }}"
        class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors {{ request()->routeIs('dashboard') ? 'bg-primary text-primary-content shadow-lg shadow-primary/30' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}"
    >
        <x-menu-icon icon="dashboard" class="w-5 h-5 shrink-0" />
        Dashboard
    </a>

    @if ($parentMenus->isNotEmpty())
        <p class="px-3 pt-5 pb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Master Data</p>
    @endif

    @foreach ($parentMenus as $menu)
        @php
            $children = $childMenus[$menu->id] ?? collect();
            $isActiveGroup = $children->contains(fn ($c) => $c->route && request()->routeIs($c->route));
        @endphp

        @if ($children->isNotEmpty())
            <div x-data="{ open: {{ $isActiveGroup ? 'true' : 'false' }} }">
                <button
                    type="button"
                    x-on:click="open = !open"
                    class="w-full flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors {{ $isActiveGroup ? 'text-white bg-white/5' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}"
                >
                    <x-menu-icon :icon="$menu->icon" class="w-5 h-5 shrink-0" />
                    <span class="flex-1 text-left">{{ $menu->name }}</span>
                    <svg
                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        class="w-3.5 h-3.5 shrink-0 text-slate-500 transition-transform duration-200"
                        :class="open ? 'rotate-90' : ''"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                    </svg>
                </button>

                <div
                    x-show="open"
                    x-transition:enter="transition ease-out duration-150"
                    x-transition:enter-start="opacity-0 -translate-y-1"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-100"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="mt-1 ml-[22px] pl-4 border-l border-white/10 space-y-0.5"
                >
                    @foreach ($children->sortBy('sort_order') as $child)
                        <a
                            href="{{ $child->route ? route($child->route) : '#' }}"
                            class="block rounded-lg px-3 py-2 text-sm transition-colors {{ $child->route && request()->routeIs($child->route) ? 'bg-primary/15 text-white font-medium' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}"
                        >
                            {{ $child->name }}
                        </a>
                    @endforeach
                </div>
            </div>
        @else
            <a
                href="{{ $menu->route ? route($menu->route) : '#' }}"
                class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors {{ $menu->route && request()->routeIs($menu->route) ? 'bg-primary text-primary-content shadow-lg shadow-primary/30' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}"
            >
                <x-menu-icon :icon="$menu->icon" class="w-5 h-5 shrink-0" />
                {{ $menu->name }}
            </a>
        @endif
    @endforeach
</nav>
