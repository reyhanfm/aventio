<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Repositories\Interfaces\MasterPermissionRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MasterPermissionController extends Controller
{
    public function __construct(
        protected MasterPermissionRepositoryInterface $repository
    ) {
        $this->middleware('can:master-permission.view')->only(['index']);
        $this->middleware('can:master-permission.create')->only(['create', 'store']);
        $this->middleware('can:master-permission.edit')->only(['edit', 'update']);
        $this->middleware('can:master-permission.delete')->only(['destroy']);
    }

    public function index(Request $request): View
    {
        $permissions = $this->repository->all($request->input('search'));

        return view('MasterPermission.index', compact('permissions'));
    }

    public function create(): View
    {
        return view('MasterPermission.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:TB_M_PERMISSION,name'],
        ]);

        $this->repository->create($data);

        return redirect()->route('master-permission.index')->with('success', 'Permission berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        $permission = $this->repository->find($id);

        abort_if(! $permission, 404);

        return view('MasterPermission.edit', compact('permission'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:TB_M_PERMISSION,name,' . $id],
        ]);

        $this->repository->update($id, $data);

        return redirect()->route('master-permission.index')->with('success', 'Permission berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->repository->delete($id);

        return redirect()->route('master-permission.index')->with('success', 'Permission berhasil dihapus.');
    }
}
