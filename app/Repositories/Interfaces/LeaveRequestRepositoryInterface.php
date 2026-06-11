<?php

namespace App\Repositories\Interfaces;

use App\Models\LeaveRequest;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface LeaveRequestRepositoryInterface
{
    /**
     * Create a new leave request.
     */
    public function create(array $data): LeaveRequest;

    /**
     * Update an existing leave request.
     */
    public function update(LeaveRequest $leaveRequest, array $data): bool;

    /**
     * Delete a leave request.
     */
    public function delete(LeaveRequest $leaveRequest): bool;

    /**
     * Find a leave request by ID.
     */
    public function findById(int $id): ?LeaveRequest;

    /**
     * Get all leave requests for a user.
     */
    public function getUserRequests(int $userId): Collection;

    /**
     * Paginate leave requests for a user.
     */
    public function paginateUserRequests(int $userId, int $perPage = 10): LengthAwarePaginator;

    /**
     * Paginate all leave requests (for admin/HRD).
     */
    public function paginateAll(int $perPage = 15, ?string $status = null): LengthAwarePaginator;

    /**
     * Get approved leaves for a specific user in a given month.
     */
    public function getApprovedLeavesForUserInMonth(int $userId, int $year, int $month): Collection;
}
