<?php

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        Branch::create([
            'branch_name' => 'Main Branch - Manila',
            'branch_code' => 'MNL',
            'address' => '123 Rizal Avenue, Sta. Cruz',
            'city_municipality' => 'Manila',
            'province' => 'Metro Manila',
            'contact_number' => '+63-2-8123-4567',
            'bsp_license_number' => 'BSP-PW-2024-001',
            'bsp_license_expiry' => '2027-12-31',
            'is_active' => true,
        ]);

        Branch::create([
            'branch_name' => 'Quezon City Branch',
            'branch_code' => 'QC',
            'address' => '456 Commonwealth Avenue, Quezon City',
            'city_municipality' => 'Quezon City',
            'province' => 'Metro Manila',
            'contact_number' => '+63-2-8987-6543',
            'bsp_license_number' => 'BSP-PW-2024-002',
            'bsp_license_expiry' => '2027-12-31',
            'is_active' => true,
        ]);
    }
}
