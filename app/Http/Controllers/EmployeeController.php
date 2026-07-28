<?php

namespace App\Http\Controllers;

use App\Helpers\JsonResponseHelper;
use App\Http\Requests\EmployeeRequest;
use App\Services\EmployeeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;


class EmployeeController extends Controller
{
    /**
     * Employee Service Instance.
     */
    protected EmployeeService $employeeService;

    /**
     * Constructor.
     */
    public function __construct(EmployeeService $employeeService)
    {
        $this->employeeService = $employeeService;
    }

    /**
     * Get all employees.
     */
    public function index(): JsonResponse
{
    return $this->respond(
        $this->employeeService->getAll()
    );
}

    /**
     * Get employee by ID.
     */
    public function show(int $id): JsonResponse
{
    return $this->respond(
        $this->employeeService->getById($id),
        404
    );
}

    /**
     * Create employee.
     */
    public function store(
    EmployeeRequest $request
): JsonResponse {

    return $this->respond(
        $this->employeeService->create(
            $request->validated()
        )
    );
}

    /**
     * Update employee.
     */
    public function update(
        EmployeeRequest $request,
        int $id
    ): JsonResponse {

        $response = $this->employeeService->update(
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
     * Deactivate employee.
     */
    public function destroy(int $id): JsonResponse
{
    return $this->respond(
        $this->employeeService->delete($id),
        404
    );
}

    /**
 * Activate employee.
 */
public function activate(int $id): JsonResponse
{
    return $this->respond(
        $this->employeeService->activate($id),
        404
    );
}


//update own profile
public function updateProfile(
    Request $request
): JsonResponse {

    return response()->json(

        $this->employeeService->updateProfile(

            $request->user()->id,

            $request->all()

        )

    );

}
}