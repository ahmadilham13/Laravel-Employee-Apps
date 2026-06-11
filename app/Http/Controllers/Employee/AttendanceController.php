<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Services\AttendanceService;
use App\Services\SettingService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    /**
     * Create a new AttendanceController instance.
     */
    public function __construct(
        protected AttendanceService $attendanceService,
        protected SettingService $settingService
    ) {}

    /**
     * Display employee attendance page with today's status and history logs.
     */
    public function index(): View
    {
        return view('employee.attendances.index');
    }

    /**
     * Store a daily check-in.
     */
    public function checkin(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
        ]);

        try {
            $user = auth()->user();
            $this->attendanceService->checkin($user, $validated['latitude'], $validated['longitude']);

            return redirect()->route('attendance.index')
                ->with('success', 'Checked in successfully.');
        } catch (Exception $e) {
            return redirect()->route('attendance.index')
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Store a daily check-out.
     */
    public function checkout(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
            'early_leaving_reason' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $user = auth()->user();
            $this->attendanceService->checkout(
                $user,
                $validated['latitude'],
                $validated['longitude'],
                $validated['early_leaving_reason'] ?? null
            );

            return redirect()->route('attendance.index')
                ->with('success', 'Checked out successfully.');
        } catch (Exception $e) {
            return redirect()->route('attendance.index')
                ->with('error', $e->getMessage());
        }
    }
}
