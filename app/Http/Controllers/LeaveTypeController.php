<?php

namespace App\Http\Controllers;

use App\Http\Requests\LeaveType\StoreLeaveTypeRequest;
use App\Http\Requests\LeaveType\UpdateLeaveTypeRequest;
use App\Services\LeaveTypeService;
use Illuminate\Http\JsonResponse;

class LeaveTypeController extends Controller
{
    /**
     * Leave Type Service Instance.
     */
    protected LeaveTypeService $leaveTypeService;

    /**
     * Constructor.
     */
    public function __construct(LeaveTypeService $leaveTypeService)
    {
        $this->leaveTypeService = $leaveTypeService;
    }

    /**
     * Display all leave types.
     */
    public function index(): JsonResponse
    {
        $response = $this->leaveTypeService->getAllLeaveTypes();

        return response()->json(
            $response,
            $response['success'] ? 200 : 400
        );
    }

    /**
     * Store a newly created leave type.
     */
    public function store(StoreLeaveTypeRequest $request): JsonResponse
    {
        $response = $this->leaveTypeService->createLeaveType(
            $request->validated()
        );

        return response()->json(
            $response,
            $response['success'] ? 201 : 400
        );
    }

    /**
     * Display the specified leave type.
     */
    public function show(int $id): JsonResponse
    {
        $response = $this->leaveTypeService->getLeaveTypeById($id);

        return response()->json(
            $response,
            $response['success'] ? 200 : 404
        );
    }

    /**
     * Update the specified leave type.
     */
    public function update(
        UpdateLeaveTypeRequest $request,
        int $id
    ): JsonResponse {

        $response = $this->leaveTypeService->updateLeaveType(
            $id,
            $request->validated()
        );

        return response()->json(
            $response,
            $response['success'] ? 200 : 404
        );
    }

    /**
     * Remove the specified leave type.
     */
    public function destroy(int $id): JsonResponse
    {
        $response = $this->leaveTypeService->deleteLeaveType($id);

        return response()->json(
            $response,
            $response['success'] ? 200 : 404
        );
    }
}