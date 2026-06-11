<?php

namespace App\Repositories\Eloquent;

use App\Models\LeaveRequest;
use App\Repositories\Interfaces\LeaveRequestRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class LeaveRequestRepository implements LeaveRequestRepositoryInterface
{
    /**
     * Create a new leave request.
     */
    public function create(array $data): LeaveRequest
    {
        return LeaveRequest::create($data);
    }

    /**
     * Update an existing leave request.
     */
    public function update(LeaveRequest $leaveRequest, array $data): bool
    {
        return $leaveRequest->update($data);
    }

    /**
     * Delete a leave request.
     */
    public function delete(LeaveRequest $leaveRequest): bool
    {
        return $leaveRequest->delete();
    }

    /**
     * Find a leave request by ID.
     */
    public function findById(int $id): ?LeaveRequest
    {
        return LeaveRequest::find($id);
    }

    /**
     * Get all leave requests for a user.
     */
    public function getUserRequests(int $userId): Collection
    {
        return LeaveRequest::where('user_id', $userId)
            ->orderBy('start_date', 'desc')
            ->get();
    }

    /**
     * Paginate leave requests for a user.
     */
    public function paginateUserRequests(int $userId, int $perPage = 10): LengthAwarePaginator
    {
        return LeaveRequest::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Paginate all leave requests (for admin/HRD).
     */
    public function paginateAll(int $perPage = 15, ?string $status = null): LengthAwarePaginator
    {
        $query = LeaveRequest::with(['user', 'approver'])
            ->orderBy('created_at', 'desc');

        if ($status) {
            $query->where('status', $status);
        }

        return $query->paginate($perPage);
    }

    /**
     * Get approved leaves for a specific user in a given month.
     */
    public function getApprovedLeavesForUserInMonth(int $userId, int $year, int $month): Collection
    {
        return LeaveRequest::where('user_id', $userId)
            ->where('status', 'approved')
            ->where(function ($query) use ($year, $month) {
                $query->whereYear('start_date', $year)
                    ->whereMonth('start_date', $month)
                    ->orWhere(function ($q) use ($year, $month) {
                        $q->whereYear('end_date', $year)
                            ->whereMonth('end_date', $month);
                    });
            })
            ->get();
    }
}
