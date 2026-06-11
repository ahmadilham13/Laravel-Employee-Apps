<?php

namespace App\Services;

use App\Models\LeaveRequest;
use App\Repositories\Interfaces\LeaveRequestRepositoryInterface;
use Exception;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class LeaveRequestService
{
    public function __construct(
        protected LeaveRequestRepositoryInterface $leaveRequestRepository
    ) {}

    /**
     * Submit a new leave request.
     *
     * @throws Exception
     */
    public function submitRequest(int $userId, array $data): LeaveRequest
    {
        // Check if there are overlapping leave requests for this user
        $overlapping = LeaveRequest::where('user_id', $userId)
            ->where(function ($query) use ($data) {
                $query->whereBetween('start_date', [$data['start_date'], $data['end_date']])
                    ->orWhereBetween('end_date', [$data['start_date'], $data['end_date']])
                    ->orWhere(function ($q) use ($data) {
                        $q->where('start_date', '<=', $data['start_date'])
                            ->where('end_date', '>=', $data['end_date']);
                    });
            })
            ->whereIn('status', ['pending', 'approved'])
            ->exists();

        if ($overlapping) {
            throw new Exception('Anda sudah memiliki pengajuan cuti (pending/approved) pada tanggal tersebut.');
        }

        $data['user_id'] = $userId;
        $data['status'] = 'pending';
        $data['approved_by'] = null;

        return $this->leaveRequestRepository->create($data);
    }

    /**
     * Approve a leave request.
     *
     * @throws Exception
     */
    public function approveRequest(int $leaveRequestId, int $approverId): bool
    {
        $leaveRequest = $this->leaveRequestRepository->findById($leaveRequestId);

        if (! $leaveRequest) {
            throw new Exception('Pengajuan cuti tidak ditemukan.');
        }

        if ($leaveRequest->status !== 'pending') {
            throw new Exception('Hanya pengajuan berstatus pending yang dapat di-approve.');
        }

        return $this->leaveRequestRepository->update($leaveRequest, [
            'status' => 'approved',
            'approved_by' => $approverId,
        ]);
    }

    /**
     * Reject a leave request.
     *
     * @throws Exception
     */
    public function rejectRequest(int $leaveRequestId, int $approverId): bool
    {
        $leaveRequest = $this->leaveRequestRepository->findById($leaveRequestId);

        if (! $leaveRequest) {
            throw new Exception('Pengajuan cuti tidak ditemukan.');
        }

        if ($leaveRequest->status !== 'pending') {
            throw new Exception('Hanya pengajuan berstatus pending yang dapat di-reject.');
        }

        return $this->leaveRequestRepository->update($leaveRequest, [
            'status' => 'rejected',
            'approved_by' => $approverId,
        ]);
    }

    /**
     * Cancel a pending leave request (by the employee).
     *
     * @throws Exception
     */
    public function cancelRequest(int $leaveRequestId, int $userId): bool
    {
        $leaveRequest = $this->leaveRequestRepository->findById($leaveRequestId);

        if (! $leaveRequest) {
            throw new Exception('Pengajuan cuti tidak ditemukan.');
        }

        // abort_if check is done in controller usually, but we can enforce it here too
        if ($leaveRequest->user_id !== $userId) {
            throw new Exception('Anda tidak memiliki akses untuk membatalkan pengajuan cuti ini.');
        }

        if ($leaveRequest->status !== 'pending') {
            throw new Exception('Hanya pengajuan berstatus pending yang dapat dibatalkan.');
        }

        return $this->leaveRequestRepository->delete($leaveRequest);
    }

    /**
     * Get paginated user requests.
     */
    public function getUserRequests(int $userId, int $perPage = 10): LengthAwarePaginator
    {
        return $this->leaveRequestRepository->paginateUserRequests($userId, $perPage);
    }

    /**
     * Get all paginated requests for admin.
     */
    public function getAllRequests(int $perPage = 15, ?string $status = null): LengthAwarePaginator
    {
        return $this->leaveRequestRepository->paginateAll($perPage, $status);
    }

    /**
     * Check if a user is on an approved leave for a specific date.
     */
    public function isUserOnLeave(int $userId, string $date): bool
    {
        return LeaveRequest::where('user_id', $userId)
            ->where('status', 'approved')
            ->where('start_date', '<=', $date)
            ->where('end_date', '>=', $date)
            ->exists();
    }

    /**
     * Get approved leaves for calendar.
     */
    public function getApprovedLeavesForUserInMonth(int $userId, int $year, int $month): Collection
    {
        return $this->leaveRequestRepository->getApprovedLeavesForUserInMonth($userId, $year, $month);
    }
}
