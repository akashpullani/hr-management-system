<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Log;

class EmployeeService
{
    /**
     * Generate Employee Code.
     */
    /**
 * Generate employee code using employee ID.
 */
private function generateEmployeeCode(int $employeeId): string
{
    return 'EMP' . str_pad(
        (string) $employeeId,
        4,
        '0',
        STR_PAD_LEFT
    );
}

    /**
 * Check if the official email already exists.
 */
private function employeeEmailExists(string $email): bool
{
    return DB::table('employees')
        ->where('official_email', $email)
        ->exists();
}

/**
 * Check whether the designation belongs to the selected department.
 */
private function designationBelongsToDepartment(
    int $departmentId,
    int $designationId
): bool {

    return DB::table('designations')
        ->where('id', $designationId)
        ->where('department_id', $departmentId)
        ->exists();
}

/**
 * Prepare employee data.
 */
private function prepareEmployeeData(array $data): array
{
    return [       //Instead of preparing the employee data separately in every method, you created a reusable helper method.

        'role_id'        => $data['role_id'],

        'department_id'  => $data['department_id'],

        'designation_id' => $data['designation_id'],

        'full_name'      => $data['full_name'],

        'official_email' => $data['official_email'],

        'mobile_number'  => $data['mobile_number'],

        'gender'         => $data['gender'],

        'date_of_birth'  => $data['date_of_birth'],

        'joining_date'   => $data['joining_date'],

        'salary'         => $data['salary']

    ];
}
/**
 * Insert employee.
 */
private function insertEmployee(array $data): int
{
    $employee = $this->prepareEmployeeData($data);

    $employee['password'] = Hash::make($data['password']);

    $employee['status'] = 'active';

    $employee['created_at'] = now();

    $employee['updated_at'] = now();

    return DB::table('employees')->insertGetId($employee);
}

/**
 * Update employee code.
 */
private function updateEmployeeCode(
    int $employeeId,
    string $employeeCode
): void {

    DB::table('employees')
        ->where('id', $employeeId)
        ->update([

            'employee_code' => $employeeCode,
            'updated_at' => now()

        ]);
}

/**
 * Check if the official email already exists
 * excluding the current employee.
 */
private function employeeEmailExistsForUpdate(
    int $employeeId,
    string $email
): bool {

    return DB::table('employees')
        ->where('official_email', $email)
        ->where('id', '!=', $employeeId)
        ->exists();
}

/**
 * Check whether employee exists.
 */
private function employeeExists(int $employeeId): bool
{
    return DB::table('employees')
        ->where('id', $employeeId)
        //->where('status', 'active')
        ->exists();
}



/**
 * Initialize leave balances for a newly created employee.
 */
private function initializeLeaveBalances(int $employeeId): void
{
    $leaveTypes = DB::table('leave_types')
        ->where('status', true)
        ->get();

    foreach ($leaveTypes as $leaveType) {

        DB::table('employee_leave_balances')->insert([
            'employee_id'    => $employeeId,
            'leave_type_id'  => $leaveType->id,
            'total_days'     => $leaveType->yearly_limit ?? 0,
            'used_days'      => 0,
            'available_days' => $leaveType->yearly_limit ?? 0,
            'year'           => now()->year,
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);
    }
}
    /**
     * Get all employees.
     */
    public function getAll(): array
    {
        $employees = DB::table('employees')
            ->join('roles', 'employees.role_id', '=', 'roles.id')
            ->join('departments', 'employees.department_id', '=', 'departments.id')
            ->join('designations', 'employees.designation_id', '=', 'designations.id')
            ->select(
                'employees.id',
                'employees.employee_code',
                'employees.full_name',
                'employees.official_email',
                'employees.mobile_number',
                'roles.role_name',
                'departments.department_name',
                'designations.designation_name',
                'employees.salary',
                'employees.status'
            )
            ->where('employees.status', 'active')
            ->orderBy('employees.id')
            ->get();

        return [
            'success' => true,
            'message' => 'Employees fetched successfully.',
            'data' => $employees
        ];
    }

    /**
     * Get employee by ID.
     */
    /**
 * Get employee by ID.
 */
public function getById(int $id): array
{
    $employee = DB::table('employees')
        ->join('roles', 'employees.role_id', '=', 'roles.id')
        ->join('departments', 'employees.department_id', '=', 'departments.id')
        ->join('designations', 'employees.designation_id', '=', 'designations.id')
        ->select(
            'employees.id',
            'employees.employee_code',
            'employees.full_name',
            'employees.official_email',
            'employees.mobile_number',
            'employees.gender',
            'employees.date_of_birth',
            'employees.joining_date',
            'employees.salary',
            'employees.status',
            'roles.id as role_id',
            'roles.role_name',
            'departments.id as department_id',
            'departments.department_name',
            'designations.id as designation_id',
            'designations.designation_name'
        )
        ->where('employees.id', $id)
        ->where('employees.status', 'active')
        ->first();

    if (!$employee) {
        return [
            'success' => false,
            'message' => 'Employee not found.'
        ];
    }

    return [
        'success' => true,
        'message' => 'Employee fetched successfully.',
        'data' => $employee
    ];
}

    /**
     * Create employee.
     */
    /**
 * Create a new employee.
 */
/**
 * Create employee.
 */
public function create(array $data): array
{
    if ($this->employeeEmailExists($data['official_email'])) {

        return [
            'success' => false,
            'message' => 'Official email already exists.'
        ];
    }

    if (
        !$this->designationBelongsToDepartment(
            $data['department_id'],
            $data['designation_id']
        )
    ) {

        return [
            'success' => false,
            'message' => 'Selected designation does not belong to the selected department.'
        ];
    }

    DB::beginTransaction();

    try {

        // Insert employee
        $employeeId = $this->insertEmployee($data);

        // Generate employee code
        $employeeCode = $this->generateEmployeeCode($employeeId);

        // Update employee code
        $this->updateEmployeeCode(
            $employeeId,
            $employeeCode
        );

        // Initialize leave balances
        $this->initializeLeaveBalances($employeeId);

        DB::commit();

        return [

            'success' => true,

            'message' => 'Employee created successfully.',

            'data' => [

                'id' => $employeeId,

                'employee_code' => $employeeCode

            ]
        ];

    } catch (\Throwable $e) {

    Log::error ($e->getMessage());

        DB::rollBack();

         

        return [

            'success' => false,

            'message' => 'Failed to create employee.',

            'error' =>$e->getMessage()
        ];

            Log::error ($e->getMessage());

        
    }
}

/**
 * Update employee.
 */
/**
 * Update employee.
 */
private function updateEmployee(
    int $employeeId,
    array $data
): void {

    $employee = $this->prepareEmployeeData($data);

    if (!empty($data['password'])) {

        $employee['password'] = Hash::make($data['password']);
    }

    $employee['updated_at'] = now();

    DB::table('employees')
        ->where('id', $employeeId)
        ->update($employee);
}

    /**
     * Update employee.
     */
    public function update(
    int $employeeId,
    array $data
): array {

    if (!$this->employeeExists($employeeId)) {

        return [
            'success' => false,
            'message' => 'Employee not found.'
        ];
    }

    if (
        $this->employeeEmailExistsForUpdate(
            $employeeId,
            $data['official_email']
        )
    ) {

        return [
            'success' => false,
            'message' => 'Official email already exists.'
        ];
    }

    if (
        !$this->designationBelongsToDepartment(
            $data['department_id'],
            $data['designation_id']
        )
    ) {

        return [
            'success' => false,
            'message' => 'Selected designation does not belong to the selected department.'
        ];
    }

    DB::beginTransaction();

    try {

        $this->updateEmployee(
            $employeeId,
            $data
        );

        DB::commit();

        return [

            'success' => true,

            'message' => 'Employee updated successfully.'

        ];

    } catch (\Throwable $e) {

    Log::error($e->getMessage());

        DB::rollBack();

        return [

            'success' => false,

            'message' => 'Failed to update employee.',

            'error' => $e->getMessage()

        ];
    }
}


/**
 * Deactivate employee.
 */
private function deactivateEmployee(int $employeeId): void
{
    DB::table('employees')
        ->where('id', $employeeId)
        ->update([
            'status' => 'inactive',
            'updated_at' => now()
        ]);
}

private function activateEmployee(int $employeeId):void
{
    DB::table('employees')
    ->where('id',$employeeId)
    ->update([
        'status'=>"active",
        'updated_at'=>now()
    ]);

}

    /**
     * Deactivate employee.
     */
public function delete(int $employeeId): array
{
    if (!$this->employeeExists($employeeId)) {
        return [
            'success' => false,
            'message' => 'Employee not found.'
        ];
    }

    DB::beginTransaction();

    try {

        $this->deactivateEmployee($employeeId);

        DB::commit();

        return [
            'success' => true,
            'message' => 'Employee deactivated successfully.'
        ];

    } catch (\Throwable $e) {
        Log::error($e->getMessage());

        DB::rollBack();

        return [
            'success' => false,
            'message' => 'Failed to deactivate employee.',
            'error' => $e->getMessage()
        ];
    }
}

/**
 * Activate employee.
 */
public function activate(int $employeeId): array
{
    if (!$this->employeeExists($employeeId)) {

        return [
            'success' => false,
            'message' => 'Employee not found.'
        ];
    }

    DB::beginTransaction();

    try {

        $this->activateEmployee($employeeId);

           

        DB::commit();

        return [

            'success' => true,

            'message' => 'Employee activated successfully.'

        ];

    } catch (\Throwable $e) {
        Log::error($e->getMessage());

        DB::rollBack();

        return [

            'success' => false,

            'message' => 'Failed to activate employee.',

            'error' => $e->getMessage()

        ];
    }
}

public function updateProfile(
    int $employeeId,
    array $data
): array {

    DB::table('employees')
        ->where('id', $employeeId)
        ->update([

            'full_name' => $data['full_name'],

            'mobile_number' => $data['mobile_number'],

            'updated_at' => now()

        ]);

    return [

        'success' => true,

        'message' => 'Profile updated successfully.'

    ];

}
}