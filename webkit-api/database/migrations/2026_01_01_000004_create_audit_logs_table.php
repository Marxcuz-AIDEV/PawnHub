<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->uuid('log_id')->primary();
            $table->uuid('employee_id');
            $table->string('action', 20);
            $table->string('table_name', 50);
            $table->uuid('record_id')->nullable();
            $table->json('before_value')->nullable();
            $table->json('after_value')->nullable();
            $table->string('ip_address', 45);
            $table->text('user_agent')->nullable();
            $table->string('session_id', 100)->nullable();
            $table->timestamp('action_timestamp')->useCurrent();
            $table->date('retention_expiry');

            $table->foreign('employee_id')->references('employee_id')->on('employees');

            $table->index('employee_id', 'idx_audit_employee');
            $table->index('table_name', 'idx_audit_table');
            $table->index('record_id', 'idx_audit_record');
            $table->index('action_timestamp', 'idx_audit_timestamp');
            $table->index('action', 'idx_audit_action');
        });

        // Set retention_expiry default via raw SQL (10 years from action)
        DB::statement("ALTER TABLE audit_logs ALTER COLUMN retention_expiry SET DEFAULT (CURRENT_DATE + INTERVAL 10 YEAR)");
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
