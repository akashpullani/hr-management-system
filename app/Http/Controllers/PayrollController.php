<?php

namespace App\Http\Controllers;

use App\Http\Requests\Payroll\GeneratePayrollRequest;
use App\Services\PayrollService;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\Payroll\ExportPayrollReportRequest;
use App\Services\PayrollReportService;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PayrollController extends Controller
{
    /**
     * Payroll service instance.
     */
    protected PayrollService $payrollService;

    private PayrollReportService $payrollReportService;

    /**
     * Constructor.
     */
    public function __construct(
    PayrollService $payrollService,
    PayrollReportService $payrollReportService
) {

    $this->payrollService = $payrollService;

    $this->payrollReportService = $payrollReportService;
}

    /**
     * Generate payroll.
     */
    public function generate(
        GeneratePayrollRequest $request
    ): JsonResponse {

        $result = $this->payrollService
            ->generatePayroll(
                $request->validated()
            );

        return response()->json(
            $result,
            $result['success'] ? 201 : 400
        );
    }


    /**
 * Get all payrolls.
 */
public function index(): JsonResponse
{
    $result = $this->payrollService
        ->getAllPayrolls();

    return response()->json(
        $result,
        $result['success'] ? 200 : 400
    );
}

/**
 * Get payroll history of logged in employee.
 */
public function myPayrolls(): JsonResponse
{
    $result = $this->payrollService
        ->getMyPayrolls(
            auth()->id()
        );

    return response()->json(
        $result,
        $result['success'] ? 200 : 404
    );
}

/**
 * Export payroll report.
 */
public function export(
    ExportPayrollReportRequest $request
): StreamedResponse {

    return $this->payrollReportService
        ->exportPayrollReport(

            (int) $request->month,

            (int) $request->year

        );
}




/**
 * Download logged-in employee payroll.
 */
public function downloadMyPayroll(
    int $payrollId
): StreamedResponse {

    return $this->payrollReportService
        ->exportEmployeePayroll(

            auth()->id(),

            $payrollId

        );
}
}