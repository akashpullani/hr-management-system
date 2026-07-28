<?php

namespace App\Http\Controllers;

use App\Helpers\JsonResponseHelper;
use App\Services\RoleService;
use Illuminate\Http\JsonResponse;

class RoleController extends Controller
{
    /**
     * Role Service Instance.
     *
     * @var RoleService
     */
    protected RoleService $roleService;

    /**
     * Constructor.
     */
    public function __construct(RoleService $roleService)
    {
        $this->roleService = $roleService;
    }

    /**
     * Get all active roles.
     *
     * GET /api/roles
     */
    public function index(): JsonResponse
    {
        $roles = $this->roleService->getAllRoles();

        return JsonResponseHelper::success(
            'Roles fetched successfully.',
            $roles
        );
    }

    /**
     * Get role by ID.
     *
     * GET /api/roles/{id}
     */
    public function show(int $id): JsonResponse
    {
        $role = $this->roleService->getRoleById($id);

        if (!$role) {
            return JsonResponseHelper::error(
                'Role not found.',
                404
            );
        }

        return JsonResponseHelper::success(
            'Role fetched successfully.',
            $role
        );
    }
}