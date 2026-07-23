<?php

namespace App\Repositories\Interfaces;

interface MasterMenuSidebarRepositoryInterface
{
    public function all(?string $search = null): array;

    /** Menu aktif untuk dirender di layout sidebar, sudah difilter permission user */
    public function activeForUser(\App\Models\User $user): array;

    public function find(int $id): ?object;

    public function create(array $data): int;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;
}
