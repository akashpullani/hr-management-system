<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payrolls', function (Blueprint $table) {

            $table->id();

            $table->foreignId('employee_id')
                ->constrained('employees')
                ->cascadeOnDelete();

            $table->foreignId('salary_id')
                ->constrained('employee_salaries')
                ->cascadeOnDelete();

            $table->unsignedTinyInteger('month');

            $table->year('year');

            $table->unsignedInteger('working_days');

            $table->decimal('paid_leave_days', 5, 2)
                ->default(0);

            $table->decimal('unpaid_leave_days', 5, 2)
                ->default(0);

            $table->decimal('gross_salary', 10, 2);

            $table->decimal('deduction', 10, 2)
                ->default(0);

            $table->decimal('net_salary', 10, 2);

            

            $table->timestamp('generated_at');

            $table->timestamps();

            $table->unique([
                'employee_id',
                'month',
                'year'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payrolls');
    }
};