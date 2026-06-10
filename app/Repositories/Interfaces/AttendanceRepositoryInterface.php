<?php

namespace App\Repositories\Interfaces;

use App\Models\Attendance;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface AttendanceRepositoryInterface
{
    /**
     * Find today's attendance record for a user.
     */
    public function findTodayForUser(int $userId): ?Attendance;

    /**
     * Get attendance records filtered by date range and user.
     *
     * @return Collection<int, Attendance>
     */
    public function findByDateRange(?string $startDate = null, ?string $endDate = null, ?int $userId = null): Collection;

    /**
     * Paginate logs for admin dashboard.
     */
    public function paginateLogs(int $perPage = 15, ?string $date = null, ?string $search = null): LengthAwarePaginator;

    /**
     * Paginate logs for specific user.
     */
    public function getUserLogsPaginated(int $userId, int $perPage = 10): LengthAwarePaginator;

    /**
     * Create a new attendance record.
     */
    public function create(array $data): Attendance;

    /**
     * Update an attendance record.
     */
    public function update(Attendance $attendance, array $data): bool;
}
