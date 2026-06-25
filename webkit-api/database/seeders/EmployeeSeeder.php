<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Branch;
use App\Models\Employee;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $branch = Branch::where('branch_code', 'MNL')->first();

        $demoUsers = [
            [
                'role' => Role::APPRAISER,
                'first_name' => 'Ricardo',
                'last_name' => 'Demo',
                'email' => 'appraiser@demo.com',
                'employee_number' => '2026-0001',
            ],
            [
                'role' => Role::TELLER,
                'first_name' => 'Maria',
                'last_name' => 'Demo',
                'email' => 'teller@demo.com',
                'employee_number' => '2026-0002',
            ],
            [
                'role' => Role::BRANCH_MANAGER,
                'first_name' => 'Elena',
                'last_name' => 'Demo',
                'email' => 'branchmanager@demo.com',
                'employee_number' => '2026-0003',
            ],
            [
                'role' => Role::COMPLIANCE_OFFICER,
                'first_name' => 'Carlos',
                'last_name' => 'Demo',
                'email' => 'compliance@demo.com',
                'employee_number' => '2026-0004',
            ],
            [
                'role' => Role::SYSTEM_ADMIN,
                'first_name' => 'Alex',
                'last_name' => 'Demo',
                'email' => 'admin@demo.com',
                'employee_number' => '2026-0005',
            ],
            [
                'role' => Role::DPO,
                'first_name' => 'Diana',
                'last_name' => 'Demo',
                'email' => 'dpo@demo.com',
                'employee_number' => '2026-0006',
            ],
        ];

        foreach ($demoUsers as $userData) {
            $employee = Employee::create([
                'branch_id' => $branch->branch_id,
                'employee_number' => $userData['employee_number'],
                'first_name' => $userData['first_name'],
                'last_name' => $userData['last_name'],
                'email' => $userData['email'],
                'password_hash' => Hash::make('password', ['rounds' => 12]),
                'role' => $userData['role']->value,
                'mfa_enabled' => false, // Quick login bypasses MFA
                'is_active' => true,
                'is_approved' => true,
                'approved_at' => now(),
            ]);

            $employee->assignRole($userData['role']->value);
        }
    }
}
