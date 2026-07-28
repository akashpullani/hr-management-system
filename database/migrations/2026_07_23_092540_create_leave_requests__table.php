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
        Schema::create('leave_requests', function (Blueprint $table) {

            $table->id();

            // Employee who applied for leave
            $table->foreignId('employee_id')
                ->constrained('employees')
                ->cascadeOnDelete();

            // Type of leave
            $table->foreignId('leave_type_id')
                ->constrained('leave_types')
                ->cascadeOnDelete();

            // Leave period
            $table->date('start_date');
            $table->date('end_date');

            // Half-day leave
            $table->boolean('is_half_day')
                ->default(false);

            // Total leave days after excluding weekends
            $table->unsignedInteger('total_leave_days');

            // Reason for leave
            $table->text('reason');

            // Medical certificate (only for applicable leave types)
            $table->string('medical_certificate')
                ->nullable();

            // Leave request status
            $table->enum('status', [
                'PENDING',
                'APPROVED',
                'REJECTED',
                'CANCELLED'
            ])->default('PENDING');

            // HR who processed the request
            $table->foreignId('processed_by')
                ->nullable()
                ->constrained('employees')
                ->nullOnDelete();

            // Date & time when processed
            $table->dateTime('processed_at')
                ->nullable();

            // Reason for rejection
            $table->text('rejection_reason')
                ->nullable();

            $table->timestamps();

            // Indexes
            $table->index('employee_id');
            $table->index('leave_type_id');
            $table->index('status');
            $table->index('processed_by');
            $table->index(['start_date', 'end_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_requests');
    }
};