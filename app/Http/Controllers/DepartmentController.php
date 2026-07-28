<?php

namespace App\Http\Controllers;

use App\Helpers\JsonResponseHelper;
use App\Http\Requests\DepartmentRequest;
use App\Services\DepartmentService;
use Illuminate\Http\JsonResponse;

class DepartmentController extends Controller
{
    /**
     * Department Service Instance.
     */
    protected DepartmentService $departmentService;

    /**
     * Constructor.
     */
    public function __construct(DepartmentService $departmentService)
    {
        $this->departmentService = $departmentService;
    }

    /**
     * Get all departments.
     */
    public function index(): JsonResponse
    {
        $departments = $this->departmentService->getAll();

        return JsonResponseHelper::success(
            'Departments fetched successfully.',
            $departments
        );
    }

    /**
     * Get department by ID.
     */
    public function show(int $id): JsonResponse
    {
        $department = $this->departmentService->getById($id);

        if (!$department) {
            return JsonResponseHelper::error(
                'Department not found.',
                404
            );
        }

        return JsonResponseHelper::success(
            'Department fetched successfully.',
            $department
        );
    }

    /**
     * Create a new department.
     */
    public function store(DepartmentRequest $request): JsonResponse
    {
        $this->departmentService->create(
            $request->validated()
        );

        return JsonResponseHelper::success(
            'Department created successfully.'
        );
    }

    /**
     * Update department.
     */
    public function update(
        DepartmentRequest $request,
        int $id
    ): JsonResponse {

        $department = $this->departmentService->getById($id);

        if (!$department) {
            return JsonResponseHelper::error(
                'Department not found.',
                404
            );
        }

        $this->departmentService->update(
            $id,
            $request->validated()
        );

        return JsonResponseHelper::success(
            'Department updated successfully.'
        );
    }

    /**
     * Delete department.
     */
    public function destroy(int $id): JsonResponse
    {
        $department = $this->departmentService->getById($id);

        if (!$department) {
            return JsonResponseHelper::error(
                'Department not found.',
                404
            );
        }

        $this->departmentService->delete($id);

        return JsonResponseHelper::success(
            'Department deleted successfully.'
        );
    }
}