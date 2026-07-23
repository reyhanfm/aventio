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

<ul class="menu menu-sm gap-1 [&_li>*]:rounded-lg">
    <li>
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <x-menu-icon icon="dashboard" />
            Dashboard
        </a>
    </li>

    @if ($parentMenus->isNotEmpty())
        <li class="menu-title mt-3">
            <span class="flex items-center gap-1">Master Data</span>
        </li>
    @endif

    @foreach ($parentMenus as $menu)
        @php $children = $childMenus[$menu->id] ?? collect(); @endphp

        @if ($children->isNotEmpty())
            <li>
                <details {{ $children->contains(fn ($c) => $c->route && request()->routeIs($c->route)) ? 'open' : '' }}>
                    <summary>
                        <x-menu-icon :icon="$menu->icon" />
                        {{ $menu->name }}
                    </summary>
                    <ul>
                        @foreach ($children->sortBy('sort_order') as $child)
                            <li>
                                <a href="{{ $child->route ? route($child->route) : '#' }}"
                                   class="{{ $child->route && request()->routeIs($child->route) ? 'active' : '' }}">
                                    {{ $child->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </details>
            </li>
        @else
            <li>
                <a href="{{ $menu->route ? route($menu->route) : '#' }}"
                   class="{{ $menu->route && request()->routeIs($menu->route) ? 'active' : '' }}">
                    <x-menu-icon :icon="$menu->icon" />
                    {{ $menu->name }}
                </a>
            </li>
        @endif
    @endforeach
</ul>
