<?php

namespace App\Repositories\Interfaces;

interface MasterRoleRepositoryInterface
{
    public function all(?string $search = null): array;

    public function find(int $id): ?object;

    public function create(array $data): int;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;

    /** Sinkronkan daftar permission_id ke role (dipakai halaman assign permission) */
    public function syncPermissions(int $roleId, array $permissionIds): void;

    /** Daftar permission_id yang sudah dimiliki sebuah role (dipakai halaman assign permission) */
    public function permissionIds(int $roleId): array;
}
