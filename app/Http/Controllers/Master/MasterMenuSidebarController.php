<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Repositories\Interfaces\MasterMenuSidebarRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class MasterMenuSidebarController extends Controller implements HasMiddleware
{
    public function __construct(
        protected MasterMenuSidebarRepositoryInterface $repository
    ) {
    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:master-menu-sidebar.view', only: ['index']),
            new Middleware('can:master-menu-sidebar.create', only: ['create', 'store']),
            new Middleware('can:master-menu-sidebar.edit', only: ['edit', 'update']),
            new Middleware('can:master-menu-sidebar.delete', only: ['destroy']),
        ];
    }

    public function index(Request $request): View
    {
        $menus = $this->repository->all($request->input('search'));

        return view('MasterMenuSidebar.index', compact('menus'));
    }

    public function create(): View
    {
        $parents = $this->repository->all();

        return view('MasterMenuSidebar.create', compact('parents'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'parent_id' => ['nullable', 'integer'],
            'name' => ['required', 'string', 'max:255'],
            'route' => ['nullable', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:255'],
            'permission_name' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $this->repository->create($data);

        return redirect()->route('master-menu-sidebar.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        $menu = $this->repository->find($id);
        $parents = $this->repository->all();

        abort_if(! $menu, 404);

        return view('MasterMenuSidebar.edit', compact('menu', 'parents'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'parent_id' => ['nullable', 'integer'],
            'name' => ['required', 'string', 'max:255'],
            'route' => ['nullable', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:255'],
            'permission_name' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $this->repository->update($id, $data);

        return redirect()->route('master-menu-sidebar.index')->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->repository->delete($id);

        return redirect()->route('master-menu-sidebar.index')->with('success', 'Menu berhasil dihapus.');
    }
}
