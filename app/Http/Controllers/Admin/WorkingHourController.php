<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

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

    /**
     * Export employee working hours and dummy payroll to CSV.
     */
    public function export(Request $request): StreamedResponse
    {
        $month = $request->query('month', now()->format('Y-m'));
        $parsedMonth = Carbon::parse($month . '-01');

        $users = User::role('employee')
            ->with(['attendances' => function ($query) use ($parsedMonth) {
                $query->whereMonth('date', $parsedMonth->month)
                      ->whereYear('date', $parsedMonth->year);
            }])
            ->get();

        $fileName = 'payroll_export_' . $parsedMonth->format('Y_m') . '.csv';

        return response()->stream(function () use ($users) {
            $file = fopen('php://output', 'w');

            // Header row
            fputcsv($file, [
                'Employee Name',
                'Email',
                'Total Work Duration (Minutes)',
                'Total Overtime (Minutes)',
                'Total Deficit (Minutes)',
                '[DUMMY] Basic Salary',
                '[DUMMY] Overtime Bonus',
                '[DUMMY] Deficit Deduction',
                '[DUMMY] Net Salary',
            ]);

            // Dummy rates
            $basicSalary = 5000000;
            $overtimeRatePerMinute = 500; // e.g., 30,000 per hour
            $deficitRatePerMinute = 300;  // e.g., 18,000 per hour

            foreach ($users as $user) {
                $workMinutes = (int) $user->attendances->sum('work_duration_minutes');
                $overtimeMinutes = (int) $user->attendances->sum('overtime_minutes');
                $deficitMinutes = (int) $user->attendances->sum('deficit_minutes');

                // Dummy calculations
                // Trigger calculation based on office settings will be implemented later
                $overtimeBonus = $overtimeMinutes * $overtimeRatePerMinute;
                $deficitDeduction = $deficitMinutes * $deficitRatePerMinute;
                $netSalary = $basicSalary + $overtimeBonus - $deficitDeduction;

                fputcsv($file, [
                    $user->name,
                    $user->email,
                    $workMinutes,
                    $overtimeMinutes,
                    $deficitMinutes,
                    $basicSalary,
                    $overtimeBonus,
                    $deficitDeduction,
                    $netSalary,
                ]);
            }

            fclose($file);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ]);
    }
}
