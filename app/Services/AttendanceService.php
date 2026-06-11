<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\User;
use App\Repositories\Interfaces\AttendanceRepositoryInterface;
use Exception;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class AttendanceService
{
    public function __construct(
        protected AttendanceRepositoryInterface $attendanceRepository,
        protected SettingService $settingService
    ) {}

    /**
     * Handle user check-in.
     */
    public function checkin(User $user, float $latitude, float $longitude): Attendance
    {
        $contract = $user->contract;
        if (! $contract) {
            throw new Exception('You do not have an active work contract assigned. Please contact the administrator.');
        }

        // Check if user is on approved leave today
        $leaveService = app(LeaveRequestService::class);
        if ($leaveService->isUserOnLeave($user->id, now()->toDateString())) {
            throw new Exception('Check-in failed. Anda sedang dalam masa cuti yang disetujui.');
        }

        // Check if already checked in today
        $existing = $this->attendanceRepository->findTodayForUser($user->id);
        if ($existing) {
            throw new Exception('You have already checked in today.');
        }

        // Location check for WFO contracts
        if ($contract->work_type === 'WFO') {
            $office = $this->settingService->getOfficeSettings();
            $distance = $this->calculateDistance(
                $latitude,
                $longitude,
                (float) $office['office_latitude'],
                (float) $office['office_longitude']
            );

            if ($distance > (float) $office['office_radius']) {
                throw new Exception('Check-in failed. You are outside the allowed office radius ('.round($distance).' meters away).');
            }
        }

        $now = now();
        $currentTime = $now->toTimeString();
        $checkinStatus = ($currentTime > $contract->checkin_end) ? 'late' : 'ontime';

        return $this->attendanceRepository->create([
            'user_id' => $user->id,
            'date' => $now->toDateString(),
            'checkin_time' => $currentTime,
            'checkin_latitude' => $latitude,
            'checkin_longitude' => $longitude,
            'checkin_status' => $checkinStatus,
        ]);
    }

    /**
     * Handle user check-out.
     */
    public function checkout(User $user, float $latitude, float $longitude, ?string $reason = null): Attendance
    {
        $contract = $user->contract;
        if (! $contract) {
            throw new Exception('You do not have an active work contract assigned. Please contact the administrator.');
        }

        $attendance = $this->attendanceRepository->findTodayForUser($user->id);
        if (! $attendance) {
            throw new Exception('You must check in first before checking out.');
        }

        if ($attendance->checkout_time) {
            throw new Exception('You have already checked out today.');
        }

        // Location check for WFO contracts
        if ($contract->work_type === 'WFO') {
            $office = $this->settingService->getOfficeSettings();
            $distance = $this->calculateDistance(
                $latitude,
                $longitude,
                (float) $office['office_latitude'],
                (float) $office['office_longitude']
            );

            if ($distance > (float) $office['office_radius']) {
                throw new Exception('Check-out failed. You are outside the allowed office radius ('.round($distance).' meters away).');
            }
        }

        $now = now();
        $currentTime = $now->toTimeString();

        $checkoutStatus = 'normal';
        $earlyLeavingReason = null;

        if ($currentTime < $contract->checkout_time) {
            if (empty(trim($reason ?? ''))) {
                throw new Exception('Reason for early checkout is required.');
            }
            $checkoutStatus = 'early_leaving';
            $earlyLeavingReason = trim($reason);
        }

        // Calculate Work Duration, Overtime, and Deficit
        $checkinTime = \Carbon\Carbon::parse($attendance->checkin_time);
        $checkoutTime = \Carbon\Carbon::parse($currentTime);
        
        $totalDurationMinutes = $checkinTime->diffInMinutes($checkoutTime);
        $breakDurationMinutes = 0;

        if ($contract->break_start && $contract->break_end) {
            $breakStart = \Carbon\Carbon::parse($contract->break_start);
            $breakEnd = \Carbon\Carbon::parse($contract->break_end);
            
            // Adjust break times to today
            $breakStart->setDate($now->year, $now->month, $now->day);
            $breakEnd->setDate($now->year, $now->month, $now->day);

            // Calculate overlap between working time and break time
            $overlapStart = $checkinTime->max($breakStart);
            $overlapEnd = $checkoutTime->min($breakEnd);

            if ($overlapStart < $overlapEnd) {
                $breakDurationMinutes = $overlapStart->diffInMinutes($overlapEnd);
            }
        }

        $workDurationMinutes = $totalDurationMinutes - $breakDurationMinutes;
        $workingHoursPerDay = $contract->working_hours_per_day ?? 480;

        $overtimeMinutes = 0;
        $deficitMinutes = 0;

        if ($workDurationMinutes > $workingHoursPerDay) {
            $overtimeMinutes = $workDurationMinutes - $workingHoursPerDay;
        } elseif ($workDurationMinutes < $workingHoursPerDay) {
            $deficitMinutes = $workingHoursPerDay - $workDurationMinutes;
        }

        $this->attendanceRepository->update($attendance, [
            'checkout_time' => $currentTime,
            'checkout_latitude' => $latitude,
            'checkout_longitude' => $longitude,
            'checkout_status' => $checkoutStatus,
            'early_leaving_reason' => $earlyLeavingReason,
            'work_duration_minutes' => $workDurationMinutes,
            'overtime_minutes' => $overtimeMinutes,
            'deficit_minutes' => $deficitMinutes,
        ]);

        return $attendance->fresh();
    }

    /**
     * Find today's attendance record for a user.
     */
    public function getTodayRecord(int $userId): ?Attendance
    {
        return $this->attendanceRepository->findTodayForUser($userId);
    }

    /**
     * Get paginated logs for a specific user.
     */
    public function getUserLogs(int $userId, int $perPage = 10): LengthAwarePaginator
    {
        return $this->attendanceRepository->getUserLogsPaginated($userId, $perPage);
    }

    /**
     * Get paginated logs for admin dashboard.
     */
    public function getAdminLogs(int $perPage = 15, ?string $date = null, ?string $search = null): LengthAwarePaginator
    {
        return $this->attendanceRepository->paginateLogs($perPage, $date, $search);
    }

    /**
     * Calculate distance between two coordinate points in meters using the Haversine formula.
     */
    public function calculateDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371000; // in meters

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
