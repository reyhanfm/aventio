<?php

namespace App\Repositories\Eloquent;

use App\Models\User;
use App\Repositories\Concerns\LoadsSqlFile;
use App\Repositories\Interfaces\MasterMenuSidebarRepositoryInterface;
use Illuminate\Support\Facades\DB;

class MasterMenuSidebarRepository implements MasterMenuSidebarRepositoryInterface
{
    use LoadsSqlFile;

    private const MODULE = 'master_menu_sidebar';

    public function all(?string $search = null): array
    {
        $rows = DB::select($this->sql(self::MODULE, 'select_all'), [
            'search' => $search ? "%{$search}%" : null,
        ]);

        return $this->castBooleans($rows, ['is_active']);
    }

    public function activeForUser(User $user): array
    {
        $menus = DB::select($this->sql(self::MODULE, 'select_active_for_sidebar'));
        $menus = $this->castBooleans($menus, ['is_active']);

        // Superadmin (role 'Super Admin') lihat semua menu.
        if ($user->hasRole('Super Admin')) {
            return $menus;
        }

        return array_values(array_filter($menus, function ($menu) use ($user) {
            // Menu tanpa permission_name dianggap menu publik (mis. Dashboard).
            return blank($menu->permission_name) || $user->can($menu->permission_name);
        }));
    }

    public function find(int $id): ?object
    {
        $rows = DB::select($this->sql(self::MODULE, 'select_by_id'), ['id' => $id]);

        return $this->castBooleans($rows[0] ?? null, ['is_active']);
    }

    public function create(array $data): int
    {
        $rows = DB::select($this->sql(self::MODULE, 'insert'), [
            'parent_id' => $data['parent_id'] ?? null,
            'name' => $data['name'],
            'route' => $data['route'] ?? null,
            'icon' => $data['icon'] ?? null,
            'permission_name' => $data['permission_name'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $data['is_active'] ?? true,
        ]);

        return $rows[0]->id;
    }

    public function update(int $id, array $data): bool
    {
        return DB::affectingStatement($this->sql(self::MODULE, 'update'), [
            'id' => $id,
            'parent_id' => $data['parent_id'] ?? null,
            'name' => $data['name'],
            'route' => $data['route'] ?? null,
            'icon' => $data['icon'] ?? null,
            'permission_name' => $data['permission_name'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $data['is_active'] ?? true,
        ]) > 0;
    }

    public function delete(int $id): bool
    {
        return DB::affectingStatement($this->sql(self::MODULE, 'delete'), ['id' => $id]) > 0;
    }
}
