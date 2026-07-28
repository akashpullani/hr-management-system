<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Salary\StoreSalaryRequest;
use App\Services\SalaryService;
use Illuminate\Http\JsonResponse;

class SalaryController extends Controller
{
    /**
     * Salary service instance.
     */
    protected SalaryService $salaryService;

    /**
     * Constructor.
     */
    public function __construct(SalaryService $salaryService)
    {
        $this->salaryService = $salaryService;
    }

    /**
     * Assign salary to an employee.
     */
    public function store(
        StoreSalaryRequest $request
    ): JsonResponse {

        $result = $this->salaryService
            ->assignSalary(
                $request->validated()
            );

        return response()->json(
            $result,
            $result['success'] ? 201 : 400
        );
    }

    /**
 * Get current salary.
 */
public function show(int $employeeId): JsonResponse
{
    $result = $this->salaryService
        ->getCurrentSalary($employeeId);

    return response()->json(
        $result,
        $result['success'] ? 200 : 404
    );
}

/**
 * Get salary history.
 */
public function history(
    int $employeeId
): JsonResponse {

    $result = $this->salaryService
        ->getSalaryHistory($employeeId);

    return response()->json(
        $result,
        $result['success'] ? 200 : 404
    );
}
}