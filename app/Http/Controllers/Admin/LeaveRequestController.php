<?php

namespace App\Http\Controllers\Admin;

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
     * Display a listing of leave requests.
     */
    public function index(Request $request): View
    {
        $status = $request->input('status');
        $leaveRequests = $this->leaveRequestService->getAllRequests(15, $status);

        return view('admin.leaves.index', compact('leaveRequests'));
    }

    /**
     * Approve the specified leave request.
     */
    public function approve(LeaveRequest $leaveRequest): RedirectResponse
    {
        try {
            $this->leaveRequestService->approveRequest($leaveRequest->id, auth()->id());

            return redirect()->route('admin.leave-requests.index')
                ->with('success', 'Pengajuan cuti berhasil disetujui.');
        } catch (Exception $e) {
            return redirect()->route('admin.leave-requests.index')
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Reject the specified leave request.
     */
    public function reject(LeaveRequest $leaveRequest): RedirectResponse
    {
        try {
            $this->leaveRequestService->rejectRequest($leaveRequest->id, auth()->id());

            return redirect()->route('admin.leave-requests.index')
                ->with('success', 'Pengajuan cuti berhasil ditolak.');
        } catch (Exception $e) {
            return redirect()->route('admin.leave-requests.index')
                ->with('error', $e->getMessage());
        }
    }
}
