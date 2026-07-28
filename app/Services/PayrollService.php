<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use App\Jobs\SendPayrollMailJob;

class PayrollService
{
/**
 * Check whether payroll already exists.
 */
private function payrollAlreadyGenerated(
    int $month,
    int $year
): bool {

    return DB::table('payrolls')
        ->where('month', $month)
        ->where('year', $year)
        ->exists();
}

/**
 * Get all active employees.
 */
private function getActiveEmployees()
{
    return DB::table('employees')
        ->where('status', true)
        ->orderBy('id')
        ->get();
}

/**
 * Get active salary.
 */
private function getActiveSalary(
    int $employeeId
): object {

    $salary = DB::table('employee_salaries')
        ->where('employee_id', $employeeId)
        ->where('status', 'active')
        ->first();

    if (!$salary) {

        throw new Exception(
            'Active salary not found.'
        );
    }

    return $salary;
}


/**
 * Calculate working days in a month.
 */
private function calculateWorkingDays(
    int $month,
    int $year
): int {

    $startDate = Carbon::create($year, $month, 1);

    $endDate = $startDate->copy()->endOfMonth();

    $workingDays = 0;

    foreach (CarbonPeriod::create($startDate, $endDate) as $date) {

        if (!$date->isWeekend()) {
            $workingDays++;
        }
    }

    return $workingDays;
}

private function calculateLeaveDaysForMonth(int $employeeId, int $month, int $year, bool $isPaid): float {
    $startOfMonth = Carbon::create($year, $month, 1)->startOfDay();
    $endOfMonth = $startOfMonth->copy()->endOfMonth();

    $leaves = DB::table('leave_requests as lr')
        ->join('leave_types as lt', 'lt.id', '=', 'lr.leave_type_id')
        ->where('lr.employee_id', $employeeId)
        ->where('lr.status', 'APPROVED')
        ->where('lt.is_paid', $isPaid)
        ->where(function ($query) use ($startOfMonth, $endOfMonth) {
            $query->where('lr.start_date', '<=', $endOfMonth->format('Y-m-d'))
                  ->where('lr.end_date', '>=', $startOfMonth->format('Y-m-d'));
        })
        ->get(['lr.start_date', 'lr.end_date', 'lr.is_half_day']);

    $totalDays = 0;
    
    $holidays = DB::table('holidays')
        ->where('status', true)
        ->pluck('holiday_date')
        ->toArray();

    foreach ($leaves as $leave) {
        $leaveStart = Carbon::parse($leave->start_date)->max($startOfMonth);
        $leaveEnd = Carbon::parse($leave->end_date)->min($endOfMonth);
        
        if ($leaveStart->greaterThan($leaveEnd)) {
            continue;
        }

        $period = CarbonPeriod::create($leaveStart, $leaveEnd);
        $daysInOverlap = 0;
        
        foreach ($period as $date) {
            if ($date->isSaturday() || $date->isSunday() || in_array($date->format('Y-m-d'), $holidays)) {
                continue;
            }
            $daysInOverlap++;
        }
        
        if ($leave->is_half_day) {
            $totalDays += ($daysInOverlap > 0) ? 0.5 : 0;
        } else {
            $totalDays += $daysInOverlap;
        }
    }
    
    return (float) $totalDays;
}

/**
 * Calculate approved paid leave days.
 */
private function calculatePaidLeaveDays(
    int $employeeId,
    int $month,
    int $year
): float {
    return $this->calculateLeaveDaysForMonth($employeeId, $month, $year, true);
}

/**
 * Calculate approved unpaid leave days.
 */
private function calculateUnpaidLeaveDays(
    int $employeeId,
    int $month,
    int $year
): float {
    return $this->calculateLeaveDaysForMonth($employeeId, $month, $year, false);
}


/**
 * Calculate salary deduction.
 */
private function calculateDeduction(
    float $monthlySalary,
    int $workingDays,
    float $unpaidLeaveDays
): float {

    if ($workingDays == 0) {
        return 0;
    }

    $dailySalary = $monthlySalary / $workingDays;

    return round(
        $dailySalary * $unpaidLeaveDays,
        2
    );
}
/**
 * Generate payroll for all employees.
 */
public function generatePayroll(array $data): array
{
    DB::beginTransaction();

    try {

        // Check if payroll already generated
        if (
            $this->payrollAlreadyGenerated(
                $data['month'],
                $data['year']
            )
        ) {

            return [
                'success' => false,
                'message' => 'Payroll for the selected month has already been generated.'
            ];
        }

        // Get all active employees
        $employees = $this->getActiveEmployees();
//calculate once
        $workingDays = $this->calculateWorkingDays(
    $data['month'],
    $data['year']);

    $delay=0;   

        foreach ($employees as $employee) {

            // Get active salary
            $salary = $this->getActiveSalary(
                $employee->id
            );

            /*
             * Remaining calculations will be added
             * in the next step.
             */

            


$paidLeaveDays = $this->calculatePaidLeaveDays(
    $employee->id,
    $data['month'],
    $data['year']
);

$unpaidLeaveDays = $this->calculateUnpaidLeaveDays(
    $employee->id,
    $data['month'],
    $data['year']
);

$deduction = $this->calculateDeduction(
    $salary->monthly_salary,
    $workingDays,
    $unpaidLeaveDays
);

$netSalary = $salary->monthly_salary - $deduction;

            // Save payroll
            $payrollId = DB::table('payrolls')
    ->insertGetId([

                    'employee_id' => $employee->id,

                    'salary_id' => $salary->id,

                    'month' => $data['month'],

                    'year' => $data['year'],

                    'working_days' => $workingDays,

                    'paid_leave_days' => $paidLeaveDays,

                    'unpaid_leave_days' => $unpaidLeaveDays,

                    'gross_salary' => $salary->monthly_salary,

                    'deduction' => $deduction,

                    'net_salary' => $netSalary,

                    'generated_at' => now(),

                    'created_at' => now(),

                    'updated_at' => now()

                ]);
////sending mail(dispatch job)
                SendPayrollMailJob::dispatch(
    $employee->id,
    $payrollId
)
->delay(now()->addSeconds($employee->id))
->afterCommit();

$delay +=2;
        }

        DB::commit();

        return [

            'success' => true,

            'message' => 'Payroll generated successfully.'

        ];

    } catch (Exception $exception) {

        DB::rollBack();

        return [

            'success' => false,

            'message' => $exception->getMessage()

        ];
    }
}

/**
 * Get all payrolls.
 */
public function getAllPayrolls(): array
{
    try {

        $payrolls = DB::table('payrolls as p')

            ->join(
                'employees as e',
                'e.id',
                '=',
                'p.employee_id'
            )

            ->join(
                'employee_salaries as es',
                'es.id',
                '=',
                'p.salary_id'
            )

            ->select(

                'p.id',

                'e.employee_code',

                'e.full_name',

                'p.month',

                'p.year',

                'es.monthly_salary as gross_salary',

                'p.paid_leave_days',

                'p.unpaid_leave_days',

                'p.deduction',

                'p.net_salary',

                'p.generated_at'

            )

            ->orderByDesc('p.year')
            ->orderByDesc('p.month')
            ->orderBy('e.full_name')

            ->get();

        return [

            'success' => true,

            'message' => 'Payrolls fetched successfully.',

            'data' => $payrolls

        ];

    } catch (Exception $exception) {

        return [

            'success' => false,

            'message' => $exception->getMessage()

        ];

    }
}

/**
 * Get logged in employee payroll.
 */
/**
 * Get payroll history of logged in employee.
 */
public function getMyPayrolls(
    int $employeeId
): array {

    try {

        $payrolls = DB::table('payrolls as p')

            ->join(
                'employee_salaries as es',
                'es.id',
                '=',
                'p.salary_id'
            )

            ->select(

                'p.id',

                'p.month',

                'p.year',

                'es.monthly_salary as gross_salary',

                'p.working_days',

                'p.paid_leave_days',

                'p.unpaid_leave_days',

                'p.deduction',

                'p.net_salary',

                'p.generated_at'

            )

            ->where(
                'p.employee_id',
                $employeeId
            )

            ->orderByDesc('p.year')

            ->orderByDesc('p.month')

            ->get();

        if ($payrolls->isEmpty()) {

            return [

                'success' => false,

                'message' => 'No payroll records found.'

            ];

        }

        return [

            'success' => true,

            'message' => 'Payroll history fetched successfully.',

            'data' => $payrolls

        ];

    } catch (Exception $exception) {

        return [

            'success' => false,

            'message' => $exception->getMessage()

        ];

    }
}





}