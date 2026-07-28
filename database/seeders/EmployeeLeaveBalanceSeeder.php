<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class EmployeeLeaveBalanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employees = DB::table('employees')
            ->where('status', true)
            ->get();

        $leaveTypes = DB::table('leave_types')
            ->where('status', true)
            ->get();

        foreach ($employees as $employee) {

            foreach ($leaveTypes as $leaveType) {

                DB::table('employee_leave_balances')->updateOrInsert(

                    [
                        'employee_id'   => $employee->id,
                        'leave_type_id' => $leaveType->id,
                        'year'          => Carbon::now()->year,
                    ],

                    [
                        'total_days'     => $leaveType->yearly_limit ?? 0,
                        'used_days'      => 0,
                        'available_days' => $leaveType->yearly_limit ?? 0,
                        'created_at'     => now(),
                        'updated_at'     => now(),
                    ]

                );
            }
        }
    }
}