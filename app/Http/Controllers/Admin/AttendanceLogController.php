<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AttendanceService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceLogController extends Controller
{
    /**
     * Create a new AttendanceLogController instance.
     */
    public function __construct(
        protected AttendanceService $attendanceService
    ) {}

    /**
     * Display a listing of employee attendance logs.
     */
    public function index(Request $request): View
    {
        $view = $request->input('view', 'list');

        if ($view === 'calendar') {
            $monthInput = $request->input('month', now()->format('Y-m'));
            try {
                $parsedDate = Carbon::createFromFormat('Y-m', $monthInput);
            } catch (\Exception $e) {
                $monthInput = now()->format('Y-m');
                $parsedDate = Carbon::createFromFormat('Y-m', $monthInput);
            }

            $year = $parsedDate->year;
            $month = $parsedDate->month;
            $daysInMonth = $parsedDate->daysInMonth;

            // Fetch employees with contracts and attendance history, eager-loading this month's records
            $employees = User::whereNotNull('contract_id')
                ->whereHas('attendances')
                ->with(['contract', 'attendances' => function ($query) use ($year, $month) {
                    $query->whereYear('date', $year)->whereMonth('date', $month);
                }, 'leaveRequests' => function ($query) use ($year, $month) {
                    $query->where('status', 'approved')
                        ->where(function ($q) use ($year, $month) {
                            $q->whereYear('start_date', $year)->whereMonth('start_date', $month)
                              ->orWhereYear('end_date', $year)->whereMonth('end_date', $month);
                        });
                }])
                ->orderBy('name', 'asc')
                ->get();

            return view('admin.attendances.calendar', compact('employees', 'monthInput', 'daysInMonth', 'year', 'month'));
        }

        $search = $request->input('search');
        $date = $request->input('date');

        // Paginate logs
        $attendances = $this->attendanceService->getAdminLogs(15, $date, $search);

        return view('admin.attendances.index', compact('attendances', 'search', 'date'));
    }
}
