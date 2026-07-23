{{--
    Sertakan komponen ini di resources/views/layouts/navigation.blade.php
    (file hasil generate Breeze) dengan: <x-dynamic-sidebar />
--}}
@php
    $menuRepository = app(\App\Repositories\Interfaces\MasterMenuSidebarRepositoryInterface::class);
    $menus = $menuRepository->activeForUser(auth()->user());
    $parentMenus = collect($menus)->whereNull('parent_id');
    $childMenus = collect($menus)->whereNotNull('parent_id')->groupBy('parent_id');
@endphp

<nav class="space-y-1">
    @foreach ($parentMenus as $menu)
        <div>
            <a href="{{ $menu->route ? route($menu->route) : '#' }}"
               class="block px-3 py-2 rounded-md text-sm font-medium
                      {{ $menu->route && request()->routeIs($menu->route) ? 'bg-indigo-100 text-indigo-700' : 'text-gray-700 hover:bg-gray-100' }}">
                {{ $menu->name }}
            </a>

            @if (isset($childMenus[$menu->id]))
                <div class="ml-4 space-y-1">
                    @foreach ($childMenus[$menu->id] as $child)
                        <a href="{{ $child->route ? route($child->route) : '#' }}"
                           class="block px-3 py-1.5 rounded-md text-sm
                                  {{ $child->route && request()->routeIs($child->route) ? 'bg-indigo-100 text-indigo-700' : 'text-gray-600 hover:bg-gray-100' }}">
                            {{ $child->name }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    @endforeach
</nav>
