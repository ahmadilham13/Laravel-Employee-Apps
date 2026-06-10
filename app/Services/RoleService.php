<?php

namespace App\Services;

use App\Repositories\Interfaces\RoleRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Spatie\Permission\Models\Role;

class RoleService
{
    /**
     * Create a new RoleService instance.
     */
    public function __construct(
        protected RoleRepositoryInterface $roleRepository
    ) {}

    /**
     * Get all roles.
     */
    public function getAllRoles(): Collection
    {
        return $this->roleRepository->all();
    }

    /**
     * Get all roles with permissions loaded and user counts.
     */
    public function getAllRolesWithRelations(): Collection
    {
        return $this->roleRepository->allWithPermissionsAndUsersCount();
    }

    /**
     * Create a new role.
     */
    public function createRole(array $data): Role
    {
        $role = $this->roleRepository->create([
            'name' => $data['name'],
            'guard_name' => 'web',
        ]);

        if (! empty($data['permissions'])) {
            $this->roleRepository->syncPermissions($role, $data['permissions']);
        }

        return $role;
    }

    /**
     * Update an existing role.
     */
    public function updateRole(Role $role, array $data): bool
    {
        // Prevent renaming the super-admin role
        if ($role->name === 'super-admin' && $data['name'] !== 'super-admin') {
            return false;
        }

        $updated = $this->roleRepository->update($role, [
            'name' => $data['name'],
        ]);

        if ($updated) {
            $permissions = $data['permissions'] ?? [];
            $this->roleRepository->syncPermissions($role, $permissions);
        }

        return $updated;
    }

    /**
     * Attempt to delete a role.
     *
     * @return string|null Error message on failure, or null on success.
     */
    public function deleteRole(Role $role): ?string
    {
        if ($role->name === 'super-admin') {
            return 'Cannot delete the Super Admin role.';
        }

        if ($role->users()->count() > 0) {
            return 'Cannot delete role that is currently assigned to users.';
        }

        $this->roleRepository->delete($role);

        return null;
    }

    /**
     * Group permissions by suffix category.
     *
     * @return array<string, \Illuminate\Support\Collection>
     */
    public function getGroupedPermissions(Collection $permissions): array
    {
        $groups = [];

        foreach ($permissions as $permission) {
            $name = $permission->name;
            $parts = explode('-', $name);

            if (count($parts) > 1) {
                $category = end($parts);
            } else {
                $category = 'general';
            }

            $groups[$category][] = $permission;
        }

        return array_map(fn ($group) => collect($group), $groups);
    }
}
