<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\DB;

class SalaryService
{
    /**
 * Get active employee.
 */
private function getEmployee(int $employeeId): object
{
    $employee = DB::table('employees')
        ->where('id', $employeeId)
        ->where('status', 'active')
        ->first();

    if (!$employee) {
        throw new Exception(
            'Employee not found or inactive.'
        );
    }

    return $employee;
}

/**
 * Assign salary to an employee.
 */
public function assignSalary(array $data): array
{
    DB::beginTransaction();

    try {

        // Check employee exists
        $this->getEmployee($data['employee_id']);

        // Get current active salary
        $activeSalary = DB::table('employee_salaries')
            ->lockForUpdate()
            ->where('employee_id', $data['employee_id'])
            ->where('status', 'active')
            ->first();

        // Deactivate previous salary
        if ($activeSalary) {

            DB::table('employee_salaries')
                ->where('id', $activeSalary->id)
                ->update([
    'status' => 'inactive',
    'updated_at' => now(),
]);
               
        }

        // Insert new salary
        $salaryId = DB::table('employee_salaries')
            ->insertGetId([

                'employee_id'    => $data['employee_id'],
                'monthly_salary' => $data['monthly_salary'],
                'effective_from' => $data['effective_from'],
                'status' => 'active',
                'created_at'     => now(),
                'updated_at'     => now(),

            ]);

        DB::commit();

        return [
            'success' => true,
            'message' => 'Salary assigned successfully.',
            'data' => [
                'salary_id' => $salaryId,
            ],
        ];

    } catch (Exception $exception) {

        DB::rollBack();

        return [
            'success' => false,
            'message' => $exception->getMessage(),
        ];
    }
}

/**
 * Get current active salary of an employee.
 */
public function getCurrentSalary(int $employeeId): array
{
    try {

        // Ensure employee exists
        $this->getEmployee($employeeId);

        $salary = DB::table('employee_salaries')
            ->where('employee_id', $employeeId)
            ->where('status', 'active')
            ->first();

        if (!$salary) {
            return [
                'success' => false,
                'message' => 'Salary not found.'
            ];
        }

        return [
            'success' => true,
            'data' => $salary
        ];

    } catch (Exception $exception) {

        return [
            'success' => false,
            'message' => $exception->getMessage()
        ];
    }
}

/**
 * Get salary history.
 */
public function getSalaryHistory(
    int $employeeId
): array {

    try {

        // Check employee exists
        $this->getEmployee($employeeId);

        $history = DB::table('employee_salaries')
            ->where('employee_id', $employeeId)
            ->orderByDesc('effective_from')
            ->get();

        return [
            'success' => true,
            'data' => $history
        ];

    } catch (Exception $exception) {

        return [
            'success' => false,
            'message' => $exception->getMessage()
        ];
    }
}

}
