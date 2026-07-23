<?php

namespace App\Repositories\Eloquent;

use App\Repositories\Concerns\LoadsSqlFile;
use App\Repositories\Interfaces\MasterPermissionRepositoryInterface;
use Illuminate\Support\Facades\DB;

class MasterPermissionRepository implements MasterPermissionRepositoryInterface
{
    use LoadsSqlFile;

    private const MODULE = 'master_permission';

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
}
