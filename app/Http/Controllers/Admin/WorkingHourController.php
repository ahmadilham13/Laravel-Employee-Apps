<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WorkingHourController extends Controller
{
    /**
     * Display a listing of employee working hours.
     */
    public function index(Request $request): View
    {
        $month = $request->query('month', now()->format('Y-m'));
        $parsedMonth = Carbon::parse($month . '-01');

        $users = User::role('employee')
            ->with(['attendances' => function ($query) use ($parsedMonth) {
                $query->whereMonth('date', $parsedMonth->month)
                      ->whereYear('date', $parsedMonth->year);
            }])
            ->paginate(15)
            ->withQueryString();

        foreach ($users as $user) {
            $user->monthly_work_minutes = $user->attendances->sum('work_duration_minutes');
            $user->monthly_overtime_minutes = $user->attendances->sum('overtime_minutes');
            $user->monthly_deficit_minutes = $user->attendances->sum('deficit_minutes');
        }

        return view('admin.working-hours.index', compact('users', 'month'));
    }
}
