<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Repositories\Interfaces\MasterPermissionRepositoryInterface;
use App\Repositories\Interfaces\MasterRoleRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class MasterRoleController extends Controller implements HasMiddleware
{
    public function __construct(
        protected MasterRoleRepositoryInterface $repository,
        protected MasterPermissionRepositoryInterface $permissionRepository,
    ) {
    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:master-role.view', only: ['index', 'edit']),
            new Middleware('can:master-role.create', only: ['create', 'store']),
            new Middleware('can:master-role.edit', only: ['edit', 'update', 'permissions', 'syncPermissions']),
            new Middleware('can:master-role.delete', only: ['destroy']),
        ];
    }

    public function index(Request $request): View
    {
        $roles = $this->repository->all($request->input('search'));

        return view('MasterRole.index', compact('roles'));
    }

    public function create(): View
    {
        return view('MasterRole.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:TB_M_ROLE,name'],
        ]);

        $this->repository->create($data);

        return redirect()->route('master-role.index')->with('success', 'Role berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        $role = $this->repository->find($id);

        abort_if(! $role, 404);

        return view('MasterRole.edit', compact('role'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:TB_M_ROLE,name,' . $id],
        ]);

        $this->repository->update($id, $data);

        return redirect()->route('master-role.index')->with('success', 'Role berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->repository->delete($id);

        return redirect()->route('master-role.index')->with('success', 'Role berhasil dihapus.');
    }

    /** Halaman centang permission untuk sebuah role */
    public function permissions(int $id): View
    {
        $role = $this->repository->find($id);

        abort_if(! $role, 404);

        $permissions = $this->permissionRepository->all();
        $assignedPermissionIds = $this->repository->permissionIds($id);

        return view('MasterRole.permissions', compact('role', 'permissions', 'assignedPermissionIds'));
    }

    public function syncPermissions(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'permission_ids' => ['array'],
            'permission_ids.*' => ['integer'],
        ]);

        $this->repository->syncPermissions($id, $data['permission_ids'] ?? []);

        return redirect()->route('master-role.index')->with('success', 'Permission role berhasil disimpan.');
    }
}
