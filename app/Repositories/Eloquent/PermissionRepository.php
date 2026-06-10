<?php

namespace App\Repositories\Eloquent;

use App\Repositories\Interfaces\PermissionRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Spatie\Permission\Models\Permission;

class PermissionRepository implements PermissionRepositoryInterface
{
    /**
     * Get all permissions.
     */
    public function all(): Collection
    {
        return Permission::all();
    }

    /**
     * Get all permissions loaded with roles and roles count.
     */
    public function allWithRolesAndRolesCount(): Collection
    {
        return Permission::with('roles')
            ->withCount('roles')
            ->get();
    }

    /**
     * Find permission by ID.
     */
    public function findById(int $id): ?Permission
    {
        return Permission::with('roles')->find($id);
    }

    /**
     * Create a new permission.
     */
    public function create(array $data): Permission
    {
        return Permission::create($data);
    }

    /**
     * Delete a permission.
     */
    public function delete(Permission $permission): bool
    {
        return $permission->delete();
    }
}
