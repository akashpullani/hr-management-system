<?php

namespace App\Console\Commands;

use App\Services\PayrollService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class GenerateMonthlyPayroll extends Command
{
    protected $signature = 'payroll:generate';

    protected $description = 'Generate monthly payroll';

    public function __construct(
        private PayrollService $payrollService
    ) {
        parent::__construct();
    }

    public function handle(): int
    {

        $currentDate = Carbon::now();
        $result = $this->payrollService->generatePayroll([
            'month' => $currentDate->month,
            'year' => $currentDate->year,
        ]);

        if ($result['success']) {
            $this->info($result['message']);

            return Command::SUCCESS;
        }

        $this->error($result['message']);

        return Command::FAILURE;
    }
}
