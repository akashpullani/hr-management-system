<?php

namespace App\Http\Controllers;

use App\Helpers\JsonResponseHelper;
use App\Http\Requests\DesignationRequest;
use App\Services\DesignationService;
use Illuminate\Http\JsonResponse;

class DesignationController extends Controller
{
    /**
     * Designation Service Instance.
     */
    protected DesignationService $designationService;

    /**
     * Constructor.
     */
    public function __construct(DesignationService $designationService)
    {
        $this->designationService = $designationService;
    }

    /**
     * Get all designations.
     */
    public function index(): JsonResponse
    {
        $response = $this->designationService->getAll();

        return JsonResponseHelper::success(
            $response['message'],
            $response['data']
        );
    }

    /**
     * Get designation by ID.
     */
    public function show(int $id): JsonResponse
    {
        $response = $this->designationService->getById($id);

        if (!$response['success']) {
            return JsonResponseHelper::error(
                $response['message'],
                404
            );
        }

        return JsonResponseHelper::success(
            $response['message'],
            $response['data']
        );
    }

    /**
     * Create designation.
     */
    public function store(DesignationRequest $request): JsonResponse
    {
        $response = $this->designationService->create(
            $request->validated()
        );

        if (!$response['success']) {
            return JsonResponseHelper::error(
                $response['message'],
                400
            );
        }

        return JsonResponseHelper::success(
            $response['message']
        );
    }

    /**
     * Update designation.
     */
    public function update(
        DesignationRequest $request,
        int $id
    ): JsonResponse {

        $response = $this->designationService->update(
            $id,
            $request->validated()
        );

        if (!$response['success']) {
            return JsonResponseHelper::error(
                $response['message'],
                400
            );
        }

        return JsonResponseHelper::success(
            $response['message']
        );
    }

    /**
     * Delete designation.
     */
    public function destroy(int $id): JsonResponse
    {
        $response = $this->designationService->delete($id);

        if (!$response['success']) {
            return JsonResponseHelper::error(
                $response['message'],
                404
            );
        }

        return JsonResponseHelper::success(
            $response['message']
        );
    }
}