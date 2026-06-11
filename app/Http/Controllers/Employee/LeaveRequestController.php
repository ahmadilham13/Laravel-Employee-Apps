<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use App\Services\LeaveRequestService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeaveRequestController extends Controller
{
    /**
     * Create a new LeaveRequestController instance.
     */
    public function __construct(
        protected LeaveRequestService $leaveRequestService
    ) {}

    /**
     * Display a listing of leave requests for the logged-in employee.
     */
    public function index(): View
    {
        $leaveRequests = $this->leaveRequestService->getUserRequests(auth()->id(), 10);

        return view('employee.leaves.index', compact('leaveRequests'));
    }

    /**
     * Show the form for creating a new leave request.
     */
    public function create(): View
    {
        return view('employee.leaves.create');
    }

    /**
     * Store a newly created leave request in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'reason' => ['required', 'string', 'min:10'],
        ]);

        try {
            $this->leaveRequestService->submitRequest(auth()->id(), $validated);

            return redirect()->route('leave-requests.index')
                ->with('success', 'Pengajuan cuti berhasil dikirim dan menunggu persetujuan.');
        } catch (Exception $e) {
            return redirect()->route('leave-requests.create')
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Cancel a pending leave request.
     */
    public function destroy(LeaveRequest $leaveRequest): RedirectResponse
    {
        try {
            $this->leaveRequestService->cancelRequest($leaveRequest->id, auth()->id());

            return redirect()->route('leave-requests.index')
                ->with('success', 'Pengajuan cuti berhasil dibatalkan.');
        } catch (Exception $e) {
            // Can be forbidden access (403) or logic error
            if ($leaveRequest->user_id !== auth()->id()) {
                abort(403);
            }

            return redirect()->route('leave-requests.index')
                ->with('error', $e->getMessage());
        }
    }
}
