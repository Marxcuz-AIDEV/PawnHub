<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('branches', function (Blueprint $table) {
            $table->uuid('branch_id')->primary();
            $table->string('branch_name', 200);
            $table->string('branch_code', 20)->unique();
            $table->text('address');
            $table->string('city_municipality', 100);
            $table->string('province', 100);
            $table->string('contact_number', 20);
            $table->string('bsp_license_number', 50)->unique();
            $table->date('bsp_license_expiry');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('city_municipality', 'idx_branches_city_municipality');
            $table->index('bsp_license_number', 'idx_branches_bsp_license');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('branches');
    }
};
