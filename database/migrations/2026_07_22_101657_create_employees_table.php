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
        Schema::create('employees', function (Blueprint $table) {

            $table->id();

            $table->string('employee_code', 20)->unique();

            $table->foreignId('role_id')
                ->constrained('roles')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('department_id')
                ->constrained('departments')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('designation_id')
                ->constrained('designations')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->string('full_name', 150);

            $table->string('official_email')->unique();

            $table->string('mobile_number', 15);

            $table->enum('gender', [
                'Male',
                'Female',
                'Other'
            ]);

            $table->date('date_of_birth');

            $table->date('joining_date');

            $table->decimal('salary', 10, 2);

            $table->string('password');

            $table->enum('status', [
                'active',
                'inactive'
            ])->default('active');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};