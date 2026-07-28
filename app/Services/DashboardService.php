<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardService
{
    public function employeeDashboard(
        int $employeeId
    ): array {

        return [
            'employee' => $this->getEmployeeInformation($employeeId),
            'leave_balance' => $this->getLeaveBalance($employeeId),
            'leave_summary' => $this->getLeaveSummary($employeeId),
            'latest_payroll' => $this->getLatestPayroll($employeeId),
            'recent_leave_requests' => $this->getRecentLeaveRequests($employeeId),
        ];

    }

    private function getEmployeeInformation(
    int $employeeId
): object {

    return DB::table('employees as e')
        ->join(
            'departments as d',
            'e.department_id',
            '=',
            'd.id'
        )
        ->join(
            'designations as des',
            'e.designation_id',
            '=',
            'des.id'
        )
        ->select(
            'e.id',
            'e.employee_code',
            'e.full_name',
            'e.official_email',
            'e.mobile_number',
            'e.gender',
            'e.date_of_birth',
            'e.joining_date',
            'e.salary',
            'e.status',
            'd.department_name',
            'des.designation_name'
        )
        ->where(
            'e.id',
            $employeeId
        )
        ->first();

}

    private function getLeaveBalance(
    int $employeeId
): array {

    return DB::table('employee_leave_balances as elb')
        ->join(
            'leave_types as lt',
            'elb.leave_type_id',
            '=',
            'lt.id'
        )
        ->select(
            'lt.leave_name',
            'elb.total_days',
            'elb.used_days',
            'elb.available_days'
        )
        ->where(
            'elb.employee_id',
            $employeeId
        )
        ->orderBy('lt.id')
        ->get()
        ->toArray();

}

    private function getLeaveSummary(
    int $employeeId
): array {

    $summary = DB::table('leave_requests')
        ->select(
            DB::raw("
                SUM(CASE WHEN status = 'PENDING' THEN 1 ELSE 0 END) AS pending
            "),
            DB::raw("
                SUM(CASE WHEN status = 'APPROVED' THEN 1 ELSE 0 END) AS approved
            "),
            DB::raw("
                SUM(CASE WHEN status = 'REJECTED' THEN 1 ELSE 0 END) AS rejected
            "),
            DB::raw("
                SUM(CASE WHEN status = 'CANCELLED' THEN 1 ELSE 0 END) AS cancelled
            ")
        )
        ->where('employee_id', $employeeId)
        ->first();

    return [
        'pending'   => (int) ($summary->pending ?? 0),
        'approved'  => (int) ($summary->approved ?? 0),
        'rejected'  => (int) ($summary->rejected ?? 0),
        'cancelled' => (int) ($summary->cancelled ?? 0),
    ];

}

    private function getLatestPayroll(
    int $employeeId
): ?object {

    return DB::table('payrolls')
        ->where('employee_id', $employeeId)
        ->orderByDesc('year')
        ->orderByDesc('month')
        ->first();

}

    private function getRecentLeaveRequests(
    int $employeeId
): array {

    return DB::table('leave_requests as lr')
        ->join(
            'leave_types as lt',
            'lr.leave_type_id',
            '=',
            'lt.id'
        )
        ->select(
            'lr.id',
            'lt.leave_name',
            'lr.start_date',
            'lr.end_date',
            'lr.total_leave_days',
            'lr.status',
            'lr.created_at'
        )
        ->where(
            'lr.employee_id',
            $employeeId
        )
        ->orderByDesc('lr.created_at')
        ->limit(5)
        ->get()
        ->toArray();

}

/**
 * HR Dashboard.
 */
public function hrDashboard(): array
{
    return [

        'employees' =>
            $this->getEmployeeStatistics(),

        'organization' =>
            $this->getOrganizationStatistics(),

        'leave_requests' =>
            $this->getLeaveStatistics(),
        /* 'payroll' =>
            $this->getPayrollStatistics(),  */

        'recent_leave_requests' =>
            $this->getRecentLeaveRequestshr()

    ];
}

/**
 * Get employee statistics.
 */
private function getEmployeeStatistics(): array
{
    return [

        'total' => (int) DB::table('employees')
            ->count(),

        'active' => (int) DB::table('employees')
            ->where(
                'status',
                true
            )
            ->count(),

        'inactive' => (int) DB::table('employees')
            ->where(
                'status',
                false
            )
            ->count()

    ];
}   
/**
 * Get organization statistics.
 */
private function getOrganizationStatistics(): array
{
    return [

        'departments' => (int) DB::table('departments')
            ->count(),

        'designations' => (int) DB::table('designations')
            ->count()

    ];
}
/**
 * Get organization statistics.
 */
/**
 * Get leave request statistics.
 */
private function getLeaveStatistics(): array
{
    return [

        'pending' => (int) DB::table('leave_requests')
            ->where(
                'status',
                'PENDING'
            )
            ->count(),

        'approved' => (int) DB::table('leave_requests')
            ->where(
                'status',
                'APPROVED'
            )
            ->count(),

        'rejected' => (int) DB::table('leave_requests')
            ->where(
                'status',
                'REJECTED'
            )
            ->count()

    ];
}

/**
 * Get payroll statistics.
 */
/*private function getPayrollStatistics(): array
{
    $currentMonth = Carbon::now()->month;

    $currentYear = Carbon::now()->year;

    $payrolls = DB::table('payrolls')
        ->whereMonth(
            'month',
            $currentMonth
        )
        ->whereYear(
            'year',
            $currentYear
        );

    return [

        'generated' => $payrolls->exists(),

        'employees_paid' => (clone $payrolls)
            ->count(),

        'total_salary' => (float) (clone $payrolls)
            ->sum('net_salary')

    ];
}*/

private function getRecentLeaveRequestshr(): array
{
    return DB::table('leave_requests as lr')
        ->join(
            'employees as e',
            'lr.employee_id',
            '=',
            'e.id'
        )
        ->join(
            'leave_types as lt',
            'lr.leave_type_id',
            '=',
            'lt.id'
        )
        ->select(
            'lr.id',
            'e.employee_code',
            'e.full_name',
            'lt.leave_name',
            'lr.start_date',
            'lr.end_date',
            'lr.total_leave_days',
            'lr.status',
            'lr.created_at'
        )
        ->latest('lr.created_at')
        ->limit(5)
        ->get()
        ->toArray();
}

/**
 * Get recent leave requests.
 */


}