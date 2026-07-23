<?php

namespace App\Repositories\Eloquent;

use App\Repositories\Concerns\LoadsSqlFile;
use App\Repositories\Interfaces\MasterUserRepositoryInterface;
use Illuminate\Support\Facades\DB;

class MasterUserRepository implements MasterUserRepositoryInterface
{
    use LoadsSqlFile;

    private const MODULE = 'master_user';

    public function all(?string $search = null): array
    {
        $rows = DB::select($this->sql(self::MODULE, 'select_all'), [
            'search' => $search ? "%{$search}%" : null,
        ]);

        return $this->castBooleans($rows, ['is_active']);
    }

    public function find(int $id): ?object
    {
        $rows = DB::select($this->sql(self::MODULE, 'select_by_id'), ['id' => $id]);

        return $this->castBooleans($rows[0] ?? null, ['is_active']);
    }

    public function create(array $data): int
    {
        $rows = DB::select($this->sql(self::MODULE, 'insert'), [
            'name' => $data['name'],
            'username' => $data['username'],
            'password' => bcrypt($data['password']),
            'is_active' => $data['is_active'] ?? true,
        ]);

        return $rows[0]->id;
    }

    public function update(int $id, array $data): bool
    {
        $affected = DB::affectingStatement($this->sql(self::MODULE, 'update'), [
            'id' => $id,
            'name' => $data['name'],
            'username' => $data['username'],
            'is_active' => $data['is_active'] ?? true,
        ]);

        if (! empty($data['password'])) {
            DB::affectingStatement($this->sql(self::MODULE, 'update_password'), [
                'id' => $id,
                'password' => bcrypt($data['password']),
            ]);
        }

        return $affected > 0;
    }

    public function delete(int $id): bool
    {
        return DB::affectingStatement($this->sql(self::MODULE, 'delete'), ['id' => $id]) > 0;
    }
}
