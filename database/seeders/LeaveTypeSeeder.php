<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LeaveTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('leave_types')->insert([

            [
                'leave_name' => 'Sick Leave',
                'yearly_limit' => 10,
                'is_paid' => true,
                'requires_medical_certificate' => true,
                'description' => 'Medical leave requiring a medical certificate.',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'leave_name' => 'Paid Leave',
                'yearly_limit' => 20,
                'is_paid' => true,
                'requires_medical_certificate' => false,
                'description' => 'Annual paid leave.',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'leave_name' => 'Optional Leave',
                'yearly_limit' => 5,
                'is_paid' => true,
                'requires_medical_certificate' => false,
                'description' => 'Optional leave for personal reasons.',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'leave_name' => 'Unpaid Leave',
                'yearly_limit' => null,
                'is_paid' => false,
                'requires_medical_certificate' => false,
                'description' => 'Leave without salary.',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}