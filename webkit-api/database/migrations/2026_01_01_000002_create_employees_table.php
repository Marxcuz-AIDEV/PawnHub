<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->uuid('employee_id')->primary();
            $table->uuid('branch_id');
            $table->string('employee_number', 20)->unique();
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('email', 100)->unique();
            $table->string('password_hash', 255);
            $table->string('role', 30);
            $table->boolean('is_licensed_auctioneer')->default(false);
            $table->boolean('mfa_enabled')->default(false);
            $table->text('mfa_secret')->nullable();
            $table->integer('failed_login_attempts')->default(0);
            $table->timestamp('locked_until')->nullable();
            $table->timestamp('last_login')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_approved')->default(false);
            $table->uuid('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            $table->foreign('branch_id')->references('branch_id')->on('branches');
            $table->foreign('approved_by')->references('employee_id')->on('employees');

            $table->index('branch_id', 'idx_employees_branch');
            $table->index('role', 'idx_employees_role');
            $table->index('email', 'idx_employees_email');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
