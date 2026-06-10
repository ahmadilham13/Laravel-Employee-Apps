<?php

namespace App\Repositories\Interfaces;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface UserRepositoryInterface
{
    /**
     * Get paginated users with their roles.
     */
    public function paginate(int $perPage = 10, ?string $search = null): LengthAwarePaginator;

    /**
     * Get all users.
     */
    public function all(): Collection;

    /**
     * Find user by ID.
     */
    public function findById(int $id): ?User;

    /**
     * Create a new user.
     */
    public function create(array $data): User;

    /**
     * Update an existing user.
     */
    public function update(User $user, array $data): bool;

    /**
     * Delete a user.
     */
    public function delete(User $user): bool;

    /**
     * Assign roles to a user.
     */
    public function assignRoles(User $user, array $roles): void;

    /**
     * Sync roles for a user.
     */
    public function syncRoles(User $user, array $roles): void;

    /**
     * Count users with super-admin role.
     */
    public function countSuperAdmins(): int;
}
