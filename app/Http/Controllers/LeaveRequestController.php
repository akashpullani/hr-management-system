<?php

namespace App\Http\Controllers;

use App\Http\Requests\LeaveRequest\RejectLeaveRequest;
use App\Http\Requests\LeaveRequest\StoreLeaveRequest;
use App\Services\LeaveRequestService;
use Illuminate\Http\JsonResponse;

class LeaveRequestController extends Controller
{
    /**
     * Leave Request Service Instance.
     */
    private LeaveRequestService $leaveRequestService;

    /**
     * Constructor.leave request dependency injection
     */
    public function __construct(
        LeaveRequestService $leaveRequestService
    ) {
        $this->leaveRequestService = $leaveRequestService;
    }

    /**
     * Display all leave requests.
     */
    public function index(): JsonResponse
    {
        $response = $this->leaveRequestService
            ->getAllLeaveRequests();

        return response()->json($response);
    }

    /**
     * Apply for leave.
     */
    public function store(
        StoreLeaveRequest $request
    ): JsonResponse {

        $employeeId = auth()->id();

        $response = $this->leaveRequestService
            ->applyLeave(
                $employeeId,
                $request->validated()
            );

        return response()->json($response);
    }

    /**
     * Display a specific leave request.
     */
    public function show(
        int $id
    ): JsonResponse {

        $response = $this->leaveRequestService
            ->getLeaveRequestById($id);

        return response()->json($response);
    }

    /**
     * Approve a leave request.
     */
    public function approve(
        int $id
    ): JsonResponse {

        $processedBy = auth()->id();

        $response = $this->leaveRequestService
            ->approveLeaveRequest(
                $id,
                $processedBy
            );

        return response()->json($response);
    }

    /**
     * Reject a leave request.
     */
    public function reject(
        RejectLeaveRequest $request,
        int $id
    ): JsonResponse {

        $processedBy = auth()->id();

        $response = $this->leaveRequestService
            ->rejectLeaveRequest(
                $id,
                $processedBy,
                $request->validated()['reason']
            );

        return response()->json($response);
    }
}