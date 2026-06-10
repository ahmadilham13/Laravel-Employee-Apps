<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AttendanceService;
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
        $search = $request->input('search');
        $date = $request->input('date');

        // Paginate logs
        $attendances = $this->attendanceService->getAdminLogs(15, $date, $search);

        return view('admin.attendances.index', compact('attendances', 'search', 'date'));
    }
}
