<?php

namespace App\Repositories\Interfaces;

interface MasterPermissionRepositoryInterface
{
    public function all(?string $search = null): array;

    public function find(int $id): ?object;

    public function create(array $data): int;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;
}
