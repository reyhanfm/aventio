<?php

namespace App\Repositories\Eloquent;

use App\Repositories\Concerns\LoadsSqlFile;
use App\Repositories\Interfaces\MasterRoleRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class MasterRoleRepository implements MasterRoleRepositoryInterface
{
    use LoadsSqlFile;

    private const MODULE = 'master_role';

    public function all(?string $search = null): array
    {
        return DB::select($this->sql(self::MODULE, 'select_all'), [
            'search' => $search ? "%{$search}%" : null,
        ]);
    }

    public function find(int $id): ?object
    {
        $rows = DB::select($this->sql(self::MODULE, 'select_by_id'), ['id' => $id]);

        return $rows[0] ?? null;
    }

    public function create(array $data): int
    {
        $rows = DB::select($this->sql(self::MODULE, 'insert'), ['name' => $data['name']]);

        return $rows[0]->id;
    }

    public function update(int $id, array $data): bool
    {
        return DB::affectingStatement($this->sql(self::MODULE, 'update'), [
            'id' => $id,
            'name' => $data['name'],
        ]) > 0;
    }

    public function delete(int $id): bool
    {
        return DB::affectingStatement($this->sql(self::MODULE, 'delete'), ['id' => $id]) > 0;
    }

    /**
     * Dipakai model Eloquent Spatie (bukan file .sql) khusus untuk sinkronisasi
     * pivot permission, supaya cache permission Spatie ikut ter-invalidate
     * secara otomatis (ini bagian internal package, bukan query bisnis kita).
     */
    public function syncPermissions(int $roleId, array $permissionIds): void
    {
        $role = Role::findById($roleId);
        $role->syncPermissions($permissionIds);
    }

    /**
     * Dipakai untuk menandai checkbox permission mana saja yang sudah
     * dimiliki role ini saat membuka halaman assign permission.
     */
    public function permissionIds(int $roleId): array
    {
        $role = Role::findById($roleId);

        return $role->permissions()->pluck('id')->toArray();
    }
}
