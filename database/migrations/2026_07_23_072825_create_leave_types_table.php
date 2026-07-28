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
        Schema::create('leave_types', function (Blueprint $table) {

            $table->id();

            $table->string('leave_name', 100)->unique();

            $table->unsignedInteger('yearly_limit')->nullable();

            $table->boolean('is_paid')->default(true);

            $table->boolean('requires_medical_certificate')->default(false);

            $table->string('description', 255)->nullable();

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
        Schema::dropIfExists('leave_types');
    }
};