<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Activitylog\Models\Activity;

class ActivityLogController extends Controller
{
    /**
     * Display a listing of the activity logs.
     */
    public function index(Request $request): View
    {
        $search = $request->input('search');
        $logName = $request->input('log_name');

        $query = Activity::with('causer', 'subject')->latest();

        if ($search) {
            $query->where('description', 'like', "%{$search}%")
                  ->orWhereHasMorph('causer', [\App\Models\User::class], function ($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
        }

        if ($logName) {
            $query->where('log_name', $logName);
        }

        $logs = $query->paginate(15)->withQueryString();
        $logNames = Activity::select('log_name')->distinct()->pluck('log_name');

        return view('admin.activity-logs.index', compact('logs', 'search', 'logNames', 'logName'));
    }
}
