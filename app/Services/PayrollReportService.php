<?php

declare(strict_types=1);

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Storage;

class PayrollReportService
{
    /**
     * Export payroll report.
     */
    public function exportPayrollReport(
        int $month,
        int $year
    ): StreamedResponse {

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

                'e.employee_code',

                'e.full_name',

                'p.month',

                'p.year',

                'es.monthly_salary',

                'p.working_days',

                'p.paid_leave_days',

                'p.unpaid_leave_days',

                'p.deduction',

                'p.net_salary',

                'p.generated_at'

            )

            ->where(
                'p.month',
                $month
            )

            ->where(
                'p.year',
                $year
            )

            ->orderBy(
                'e.full_name'
            )

            ->get();

        if ($payrolls->isEmpty()) {

            throw new Exception(
                'No payroll records found.'
            );
        }

        $spreadsheet = new Spreadsheet();

        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setTitle('Payroll Report');

        $sheet->fromArray(

            [

                [

                    'Employee Code',

                    'Employee Name',

                    'Month',

                    'Year',

                    'Gross Salary',

                    'Working Days',

                    'Paid Leave',

                    'Unpaid Leave',

                    'Deduction',

                    'Net Salary',

                    'Generated At'

                ]

            ]

        );

        $row = 2;

        foreach ($payrolls as $payroll) {

            $sheet->setCellValue(
                'A' . $row,
                $payroll->employee_code
            );

            $sheet->setCellValue(
                'B' . $row,
                $payroll->full_name
            );

            $sheet->setCellValue(
                'C' . $row,
                $payroll->month
            );

            $sheet->setCellValue(
                'D' . $row,
                $payroll->year
            );

            $sheet->setCellValue(
                'E' . $row,
                $payroll->monthly_salary
            );

            $sheet->setCellValue(
                'F' . $row,
                $payroll->working_days
            );

            $sheet->setCellValue(
                'G' . $row,
                $payroll->paid_leave_days
            );

            $sheet->setCellValue(
                'H' . $row,
                $payroll->unpaid_leave_days
            );

            $sheet->setCellValue(
                'I' . $row,
                $payroll->deduction
            );

            $sheet->setCellValue(
                'J' . $row,
                $payroll->net_salary
            );

            $sheet->setCellValue(
                'K' . $row,
                $payroll->generated_at
            );

            $row++;
        }

        foreach (range('A', 'K') as $column) {

            $sheet
                ->getColumnDimension($column)
                ->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);

        $fileName = sprintf(
            'Payroll_Report_%02d_%d.xlsx',
            $month,
            $year
        );

        return response()->streamDownload(

            function () use ($writer) {

                $writer->save('php://output');

            },

            $fileName,

            [

                'Content-Type' =>
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'

            ]

        );
    }

    /**
 * Export employee payroll.
 */
/**
 * Export employee payroll.
 */
public function exportEmployeePayroll(
    int $employeeId,
    int $payrollId
): StreamedResponse {

    try {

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

                'p.net_salary',

                'p.generated_at'

            )

            ->where(
                'p.id',
                $payrollId
            )

            ->where(
                'p.employee_id',
                $employeeId
            )

            ->first();

        if (!$payroll) {

            throw new Exception(
                'Payroll not found.'
            );
        }

        $spreadsheet = new Spreadsheet();

        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setTitle(
            'Salary Slip'
        );

        // Title
        $sheet->setCellValue(
            'A1',
            'Employee Salary Slip'
        );

        $sheet->mergeCells(
            'A1:B1'
        );

        $sheet->getStyle('A1')
            ->getFont()
            ->setBold(true)
            ->setSize(16);

        // Payroll Details
        $sheet->fromArray(

            [

                [
                    'Employee Code',
                    $payroll->employee_code
                ],

                [
                    'Employee Name',
                    $payroll->full_name
                ],

                [
                    'Official Email',
                    $payroll->official_email
                ],

                [
                    'Month',
                    $payroll->month
                ],

                [
                    'Year',
                    $payroll->year
                ],

                [
                    'Gross Salary',
                    $payroll->monthly_salary
                ],

                [
                    'Working Days',
                    $payroll->working_days
                ],

                [
                    'Paid Leave Days',
                    $payroll->paid_leave_days
                ],

                [
                    'Unpaid Leave Days',
                    $payroll->unpaid_leave_days
                ],

                [
                    'Deduction',
                    $payroll->deduction
                ],

                [
                    'Net Salary',
                    $payroll->net_salary
                ],

                [
                    'Generated At',
                    $payroll->generated_at
                ]

            ],

            null,

            'A3'

        );

        // Bold labels
        foreach (range(3, 14) as $row) {

            $sheet->getStyle(
                'A' . $row
            )
            ->getFont()
            ->setBold(true);
        }

        // Highlight Net Salary
        $sheet->getStyle('A13:B13')
            ->getFont()
            ->setBold(true);

        // Auto size columns
        foreach (range('A', 'B') as $column) {

            $sheet
                ->getColumnDimension($column)
                ->setAutoSize(true);
        }

        $writer = new Xlsx(
            $spreadsheet
        );

        $fileName = sprintf(

            'Salary_Slip_%02d_%d.xlsx',

            $payroll->month,

            $payroll->year

        );

        return response()->streamDownload(

            function () use ($writer) {

                $writer->save(
                    'php://output'
                );

            },

            $fileName,

            [

                'Content-Type' =>
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'

            ]

        );

    } catch (Exception $exception) {

        throw new Exception(
            $exception->getMessage()
        );
    }
}

/**
 * Generate employee payroll Excel file.
 */
public function generateEmployeePayrollExcel(
    int $employeeId,
    int $payrollId
): string {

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

            'p.net_salary',

            'p.generated_at'

        )

        ->where(
            'p.id',
            $payrollId
        )

        ->where(
            'p.employee_id',
            $employeeId
        )

        ->first();

    if (!$payroll) {

        throw new Exception(
            'Payroll not found.'
        );
    }

    $spreadsheet = new Spreadsheet();

    $sheet = $spreadsheet->getActiveSheet();

    $sheet->setTitle(
        'Salary Slip'
    );

    $sheet->setCellValue(
        'A1',
        'Employee Salary Slip'
    );

    $sheet->mergeCells(
        'A1:B1'
    );

    $sheet->getStyle('A1')
        ->getFont()
        ->setBold(true)
        ->setSize(16);

    $sheet->fromArray(

        [

            [
                'Employee Code',
                $payroll->employee_code
            ],

            [
                'Employee Name',
                $payroll->full_name
            ],

            [
                'Official Email',
                $payroll->official_email
            ],

            [
                'Month',
                $payroll->month
            ],

            [
                'Year',
                $payroll->year
            ],

            [
                'Gross Salary',
                $payroll->monthly_salary
            ],

            [
                'Working Days',
                $payroll->working_days
            ],

            [
                'Paid Leave Days',
                $payroll->paid_leave_days
            ],

            [
                'Unpaid Leave Days',
                $payroll->unpaid_leave_days
            ],

            [
                'Deduction',
                $payroll->deduction
            ],

            [
                'Net Salary',
                $payroll->net_salary
            ],

            [
                'Generated At',
                $payroll->generated_at
            ]

        ],

        null,

        'A3'

    );

    foreach (range(3, 14) as $row) {

        $sheet->getStyle(
            'A' . $row
        )
        ->getFont()
        ->setBold(true);
    }

    foreach (range('A', 'B') as $column) {

        $sheet
            ->getColumnDimension($column)
            ->setAutoSize(true);
    }

    Storage::makeDirectory(
        'payroll'
    );

    $fileName = sprintf(

        'Salary_Slip_%s_%02d_%d.xlsx',

        $payroll->employee_code,

        $payroll->month,

        $payroll->year

    );

    $filePath = storage_path(
        'app/payroll/' . $fileName
    );

    $writer = new Xlsx(
        $spreadsheet
    );

    $writer->save(
        $filePath
    );

    return $filePath;
}
}