<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sessions', function (Blueprint $table) {
            $table->uuid('session_id')->primary();
            $table->uuid('employee_id');
            $table->string('token_hash', 255);
            $table->string('ip_address', 45);
            $table->text('user_agent')->nullable();
            $table->timestamp('created_at');
            $table->timestamp('expires_at');
            $table->timestamp('last_activity');
            $table->boolean('is_active')->default(true);

            $table->foreign('employee_id')->references('employee_id')->on('employees');

            $table->index('employee_id', 'idx_sessions_employee');
            $table->index('token_hash', 'idx_sessions_token');
            $table->index('expires_at', 'idx_sessions_expiry');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
    }
};
