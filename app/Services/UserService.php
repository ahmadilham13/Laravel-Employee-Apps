<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;

class UserService
{
    /**
     * Create a new UserService instance.
     */
    public function __construct(
        protected UserRepositoryInterface $userRepository
    ) {}

    /**
     * Get paginated list of users.
     */
    public function getPaginatedUsers(int $perPage = 10, ?string $search = null): LengthAwarePaginator
    {
        return $this->userRepository->paginate($perPage, $search);
    }

    /**
     * Create a new user.
     */
    public function createUser(array $data): User
    {
        $data['password'] = Hash::make($data['password']);

        $user = $this->userRepository->create($data);

        if (! empty($data['roles'])) {
            $this->userRepository->assignRoles($user, $data['roles']);
        }

        return $user;
    }

    /**
     * Update an existing user.
     */
    public function updateUser(User $user, array $data): bool
    {
        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $updated = $this->userRepository->update($user, $data);

        if ($updated && isset($data['roles'])) {
            $this->userRepository->syncRoles($user, $data['roles']);
        }

        return $updated;
    }

    /**
     * Attempt to delete a user.
     *
     * @return string|null Error message on failure, or null on success.
     */
    public function deleteUser(User $user, int $currentUserId): ?string
    {
        if ($currentUserId === $user->id) {
            return 'You cannot delete your own user.';
        }

        if ($user->hasRole('super-admin') && $this->userRepository->countSuperAdmins() <= 1) {
            return 'Cannot delete the only Super Admin user.';
        }

        $this->userRepository->delete($user);

        return null;
    }
}
