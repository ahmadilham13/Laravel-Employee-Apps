<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\LeaveRequestResource;
use App\Models\LeaveRequest;
use App\Services\LeaveRequestService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UserLeaveRequestController extends Controller
{
    public function __construct(
        protected LeaveRequestService $leaveRequestService
    ) {}

    /**
     * Get Leave Requests List
     *
     * Retrieves a paginated list of leave requests for the authenticated employee.
     *
     * @group Employee Leave Requests
     *
     * @authenticated
     *
     * @queryParam page int The page number to retrieve. Default: 1. Example: 1
     * @queryParam per_page int The number of records to return per page. Default: 10. Example: 15
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = (int) $request->input('per_page', 10);
        $requests = $this->leaveRequestService->getUserRequests($request->user()->id, $perPage);

        return LeaveRequestResource::collection($requests);
    }

    /**
     * Submit Leave Request
     *
     * Submits a new leave request for the authenticated employee. 
     * The start date must be today or later, and the end date must be after or equal to the start date.
     *
     * @group Employee Leave Requests
     *
     * @authenticated
     *
     * @bodyParam start_date date required The start date of the leave request. Example: 2026-06-15
     * @bodyParam end_date date required The end date of the leave request. Example: 2026-06-17
     * @bodyParam reason string required The reason for the leave request. Example: Liburan keluarga
     */
    public function store(Request $request): JsonResponse|LeaveRequestResource
    {
        $validated = $request->validate([
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'reason' => ['required', 'string', 'max:255'],
        ]);

        try {
            $leaveRequest = $this->leaveRequestService->submitRequest($request->user()->id, $validated);

            return new LeaveRequestResource($leaveRequest);
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Cancel Leave Request
     *
     * Cancels a specific pending leave request.
     *
     * @group Employee Leave Requests
     *
     * @authenticated
     *
     * @urlParam leaveRequest int required The ID of the leave request. Example: 1
     */
    public function cancel(Request $request, LeaveRequest $leaveRequest): JsonResponse
    {
        try {
            $this->leaveRequestService->cancelRequest($leaveRequest->id, $request->user()->id);

            return response()->json([
                'message' => 'Pengajuan cuti berhasil dibatalkan.',
            ]);
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 403);
        }
    }
}
