<?php

namespace App\Services;

use App\Repositories\Interfaces\PermissionRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Spatie\Permission\Models\Permission;

class PermissionService
{
    /**
     * Create a new PermissionService instance.
     */
    public function __construct(
        protected PermissionRepositoryInterface $permissionRepository
    ) {}

    /**
     * Get all permissions with their roles and count of roles.
     */
    public function getAllPermissionsWithRelations(): Collection
    {
        return $this->permissionRepository->allWithRolesAndRolesCount();
    }

    /**
     * Get all permissions.
     */
    public function getAllPermissions(): Collection
    {
        return $this->permissionRepository->all();
    }

    /**
     * Create a new permission.
     */
    public function createPermission(array $data): Permission
    {
        // Format names to lowercase with dashes
        $name = str_replace(' ', '-', strtolower($data['name']));

        return $this->permissionRepository->create([
            'name' => $name,
            'guard_name' => 'web',
        ]);
    }

    /**
     * Attempt to delete a permission.
     *
     * @return string|null Error message on failure, or null on success.
     */
    public function deletePermission(Permission $permission): ?string
    {
        if ($permission->roles()->count() > 0) {
            return 'Cannot delete permission that is assigned to roles.';
        }

        $this->permissionRepository->delete($permission);

        return null;
    }
}
