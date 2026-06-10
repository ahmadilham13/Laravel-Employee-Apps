<?php

namespace App\Repositories\Interfaces;

use Illuminate\Database\Eloquent\Collection;
use Spatie\Permission\Models\Permission;

interface PermissionRepositoryInterface
{
    /**
     * Get all permissions.
     */
    public function all(): Collection;

    /**
     * Get all permissions loaded with roles and roles count.
     */
    public function allWithRolesAndRolesCount(): Collection;

    /**
     * Find permission by ID.
     */
    public function findById(int $id): ?Permission;

    /**
     * Create a new permission.
     */
    public function create(array $data): Permission;

    /**
     * Delete a permission.
     */
    public function delete(Permission $permission): bool;
}
