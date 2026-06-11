<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WorkingHourController extends Controller
{
    /**
     * Display a listing of the working hours.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $month = $request->query('month', now()->format('Y-m'));
        $parsedMonth = Carbon::parse($month . '-01');

        $query = Attendance::where('user_id', $user->id)
            ->whereMonth('date', $parsedMonth->month)
            ->whereYear('date', $parsedMonth->year);

        $attendances = (clone $query)->orderBy('date', 'desc')->paginate(15)->withQueryString();

        // Calculate summary for selected month
        $monthlySummary = [
            'total_work_minutes' => (clone $query)->sum('work_duration_minutes'),
            'total_overtime_minutes' => (clone $query)->sum('overtime_minutes'),
            'total_deficit_minutes' => (clone $query)->sum('deficit_minutes'),
        ];

        // Calculate summary for current week
        $startOfWeek = now()->startOfWeek();
        $endOfWeek = now()->endOfWeek();

        $weeklyQuery = Attendance::where('user_id', $user->id)
            ->whereBetween('date', [$startOfWeek->toDateString(), $endOfWeek->toDateString()]);

        $weeklySummary = [
            'total_work_minutes' => (clone $weeklyQuery)->sum('work_duration_minutes'),
            'total_overtime_minutes' => (clone $weeklyQuery)->sum('overtime_minutes'),
            'total_deficit_minutes' => (clone $weeklyQuery)->sum('deficit_minutes'),
        ];

        return view('employee.working-hours.index', compact(
            'attendances',
            'monthlySummary',
            'weeklySummary',
            'month'
        ));
    }
}
