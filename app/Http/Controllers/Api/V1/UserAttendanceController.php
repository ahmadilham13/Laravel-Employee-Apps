<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\AttendanceResource;
use App\Http\Resources\Api\V1\UserResource;
use App\Services\AttendanceService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserAttendanceController extends Controller
{
    /**
     * Create a new UserAttendanceController instance.
     */
    public function __construct(
        protected AttendanceService $attendanceService
    ) {}

    /**
     * Get profile info (Me)
     *
     * Retrieves the profile details, role assignments, and active contract details of the authenticated employee.
     *
     * @group Employee Attendance
     *
     * @authenticated
     */
    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => new UserResource($request->user()),
        ]);
    }

    /**
     * Check-In Daily Attendance
     *
     * Records the user's daily check-in. Requires GPS coordinates. Geofencing boundaries apply for WFO contracts.
     *
     * @group Employee Attendance
     *
     * @authenticated
     *
     * @bodyParam latitude float required The latitude coordinate of the user's current location. Example: -6.200120
     * @bodyParam longitude float required The longitude coordinate of the user's current location. Example: 106.816690
     */
    public function checkin(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
        ]);

        try {
            $user = $request->user();
            $attendance = $this->attendanceService->checkin(
                $user,
                $validated['latitude'],
                $validated['longitude']
            );

            return response()->json([
                'status' => 'success',
                'message' => __('Checked in successfully.'),
                'data' => new AttendanceResource($attendance),
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Check-Out Daily Attendance
     *
     * Records the user's daily check-out. If checkout occurs before the contract's checkout_time, a reason is required.
     *
     * @group Employee Attendance
     *
     * @authenticated
     *
     * @bodyParam latitude float required The latitude coordinate of the user's location. Example: -6.200120
     * @bodyParam longitude float required The longitude coordinate of the user's location. Example: 106.816690
     * @bodyParam early_leaving_reason string The justification reason for checking out prior to the shift end time. Example: Had a doctor's appointment.
     */
    public function checkout(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
            'early_leaving_reason' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $user = $request->user();
            $attendance = $this->attendanceService->checkout(
                $user,
                $validated['latitude'],
                $validated['longitude'],
                $validated['early_leaving_reason'] ?? null
            );

            return response()->json([
                'status' => 'success',
                'message' => __('Checked out successfully.'),
                'data' => new AttendanceResource($attendance),
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Get Attendance History Logs
     *
     * Retrieves a paginated list of historical attendance logs for the authenticated employee.
     *
     * @group Employee Attendance
     *
     * @authenticated
     *
     * @queryParam page int The page number to retrieve. Default: 1. Example: 1
     * @queryParam per_page int The number of records to return per page. Default: 15. Example: 10
     */
    public function logs(Request $request): JsonResponse
    {
        $user = $request->user();
        $perPage = (int) $request->input('per_page', 15);
        $logs = $this->attendanceService->getUserLogs($user->id, $perPage);

        return response()->json([
            'status' => 'success',
            'data' => AttendanceResource::collection($logs),
            'pagination' => [
                'current_page' => $logs->currentPage(),
                'last_page' => $logs->lastPage(),
                'per_page' => $logs->perPage(),
                'total' => $logs->total(),
            ],
        ]);
    }

    /**
     * Get Working Hours Summary
     *
     * Retrieves the employee's working hours summary for the specified month.
     *
     * @group Employee Attendance
     *
     * @authenticated
     *
     * @queryParam month string The month to filter by (format: YYYY-MM). Default: current month. Example: 2026-06
     * @queryParam page int The page number to retrieve. Default: 1. Example: 1
     * @queryParam per_page int The number of records to return per page. Default: 15. Example: 10
     */
    public function workingHours(Request $request): JsonResponse
    {
        $user = $request->user();

        $month = $request->query('month', now()->format('Y-m'));
        try {
            $parsedMonth = \Carbon\Carbon::parse($month . '-01');
        } catch (\Exception $e) {
            $parsedMonth = now();
            $month = $parsedMonth->format('Y-m');
        }

        $query = \App\Models\Attendance::where('user_id', $user->id)
            ->whereMonth('date', $parsedMonth->month)
            ->whereYear('date', $parsedMonth->year);

        $perPage = (int) $request->input('per_page', 15);
        $attendances = (clone $query)->orderBy('date', 'desc')->paginate($perPage);

        $monthlySummary = [
            'total_work_minutes' => (clone $query)->sum('work_duration_minutes'),
            'total_overtime_minutes' => (clone $query)->sum('overtime_minutes'),
            'total_deficit_minutes' => (clone $query)->sum('deficit_minutes'),
        ];

        $startOfWeek = now()->startOfWeek();
        $endOfWeek = now()->endOfWeek();

        $weeklyQuery = \App\Models\Attendance::where('user_id', $user->id)
            ->whereBetween('date', [$startOfWeek->toDateString(), $endOfWeek->toDateString()]);

        $weeklySummary = [
            'total_work_minutes' => (clone $weeklyQuery)->sum('work_duration_minutes'),
            'total_overtime_minutes' => (clone $weeklyQuery)->sum('overtime_minutes'),
            'total_deficit_minutes' => (clone $weeklyQuery)->sum('deficit_minutes'),
        ];

        return response()->json([
            'status' => 'success',
            'data' => [
                'month' => $month,
                'monthly_summary' => $monthlySummary,
                'weekly_summary' => $weeklySummary,
                'attendances' => AttendanceResource::collection($attendances),
                'pagination' => [
                    'current_page' => $attendances->currentPage(),
                    'last_page' => $attendances->lastPage(),
                    'per_page' => $attendances->perPage(),
                    'total' => $attendances->total(),
                ],
            ]
        ]);
    }
}
