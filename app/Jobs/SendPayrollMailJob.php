<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Mail\PayrollMail;
use App\Services\PayrollReportService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class SendPayrollMailJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(
        private int $employeeId,
        private int $payrollId
    ) {
    }

    public function handle(
        PayrollReportService $reportService
    ): void {

        $payroll = DB::table('payrolls as p')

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

                'e.employee_code',

                'e.full_name',

                'e.official_email',

                'p.month',

                'p.year',

                'es.monthly_salary',

                'p.working_days',

                'p.paid_leave_days',

                'p.unpaid_leave_days',

                'p.deduction',

                'p.net_salary'

            )

            ->where(
                'p.id',
                $this->payrollId
            )

            ->where(
                'p.employee_id',
                $this->employeeId

            )

            

            ->first();

        if (!$payroll) {

            return;
        }

        $filePath = $reportService
            ->generateEmployeePayrollExcel(
                $this->employeeId,
                $this->payrollId
            );

           

        Mail::to(
            $payroll->official_email
        )->send(

            new PayrollMail(
                $payroll,
                $filePath
            )

        );

        if (file_exists($filePath)) {

            unlink($filePath);

        }
    }
}