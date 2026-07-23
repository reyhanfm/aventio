<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Repositories\Interfaces\MasterUserRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MasterUserController extends Controller
{
    public function __construct(
        protected MasterUserRepositoryInterface $repository
    ) {
        $this->middleware('can:master-user.view')->only(['index', 'show']);
        $this->middleware('can:master-user.create')->only(['create', 'store']);
        $this->middleware('can:master-user.edit')->only(['edit', 'update']);
        $this->middleware('can:master-user.delete')->only(['destroy']);
    }

    public function index(Request $request): View
    {
        $users = $this->repository->all($request->input('search'));

        return view('MasterUser.index', compact('users'));
    }

    public function create(): View
    {
        return view('MasterUser.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:TB_M_USER,username'],
            'password' => ['required', 'string', 'min:8'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $this->repository->create($data);

        return redirect()->route('master-user.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        $user = $this->repository->find($id);

        abort_if(! $user, 404);

        return view('MasterUser.edit', compact('user'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:TB_M_USER,username,' . $id],
            'password' => ['nullable', 'string', 'min:8'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $this->repository->update($id, $data);

        return redirect()->route('master-user.index')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->repository->delete($id);

        return redirect()->route('master-user.index')->with('success', 'User berhasil dihapus.');
    }
}
