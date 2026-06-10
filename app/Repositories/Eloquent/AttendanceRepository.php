<?php

namespace App\Repositories\Eloquent;

use App\Models\Attendance;
use App\Repositories\Interfaces\AttendanceRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class AttendanceRepository implements AttendanceRepositoryInterface
{
    /**
     * Find today's attendance record for a user.
     */
    public function findTodayForUser(int $userId): ?Attendance
    {
        return Attendance::where('user_id', $userId)
            ->where('date', now()->toDateString())
            ->first();
    }

    /**
     * Get attendance records filtered by date range and user.
     */
    public function findByDateRange(?string $startDate = null, ?string $endDate = null, ?int $userId = null): Collection
    {
        return Attendance::with('user.contract')
            ->when($startDate, fn ($q) => $q->where('date', '>=', $startDate))
            ->when($endDate, fn ($q) => $q->where('date', '<=', $endDate))
            ->when($userId, fn ($q) => $q->where('user_id', $userId))
            ->orderBy('date', 'desc')
            ->orderBy('checkin_time', 'desc')
            ->get();
    }

    /**
     * Paginate logs for admin dashboard.
     */
    public function paginateLogs(int $perPage = 15, ?string $date = null, ?string $search = null): LengthAwarePaginator
    {
        return Attendance::with('user.contract')
            ->when($date, fn ($q) => $q->where('date', $date))
            ->when($search, function ($q) use ($search) {
                $q->whereHas('user', function ($qu) use ($search) {
                    $qu->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('date', 'desc')
            ->orderBy('checkin_time', 'desc')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Paginate logs for specific user.
     */
    public function getUserLogsPaginated(int $userId, int $perPage = 10): LengthAwarePaginator
    {
        return Attendance::where('user_id', $userId)
            ->orderBy('date', 'desc')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Create a new attendance record.
     */
    public function create(array $data): Attendance
    {
        return Attendance::create($data);
    }

    /**
     * Update an attendance record.
     */
    public function update(Attendance $attendance, array $data): bool
    {
        return $attendance->update($data);
    }
}
