<?php

namespace App\Repositories\Interfaces;

use Illuminate\Database\Eloquent\Collection;
use Spatie\Permission\Models\Role;

interface RoleRepositoryInterface
{
    /**
     * Get all roles.
     */
    public function all(): Collection;

    /**
     * Get all roles loaded with permissions and user count.
     */
    public function allWithPermissionsAndUsersCount(): Collection;

    /**
     * Find role by ID.
     */
    public function findById(int $id): ?Role;

    /**
     * Find role by name.
     */
    public function findByName(string $name): ?Role;

    /**
     * Create a new role.
     */
    public function create(array $data): Role;

    /**
     * Update an existing role.
     */
    public function update(Role $role, array $data): bool;

    /**
     * Delete a role.
     */
    public function delete(Role $role): bool;

    /**
     * Sync permissions to a role.
     */
    public function syncPermissions(Role $role, array $permissions): void;
}
