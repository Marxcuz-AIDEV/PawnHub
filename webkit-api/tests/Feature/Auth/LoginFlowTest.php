<?php

namespace Tests\Feature\Auth;

use App\Enums\Role;
use App\Models\Branch;
use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginFlowTest extends TestCase
{
    use RefreshDatabase;

    private Branch $branch;
    private Employee $employee;

    protected function setUp(): void
    {
        parent::setUp();

        $this->branch = Branch::create([
            'branch_name' => 'Test Branch',
            'branch_code' => 'TST',
            'address' => '123 Test St',
            'city_municipality' => 'Manila',
            'province' => 'Metro Manila',
            'contact_number' => '+63-2-1234-5678',
            'bsp_license_number' => 'BSP-TEST-001',
            'bsp_license_expiry' => '2027-12-31',
        ]);

        $this->employee = Employee::create([
            'branch_id' => $this->branch->branch_id,
            'employee_number' => '2026-9001',
            'first_name' => 'Test',
            'last_name' => 'User',
            'email' => 'test@example.com',
            'password_hash' => Hash::make('Password1!', ['rounds' => 12]),
            'role' => Role::TELLER->value,
            'mfa_enabled' => false,
            'is_active' => true,
            'is_approved' => true,
        ]);
    }

    /** @test FT-1.1 */
    public function test_successful_login_without_mfa(): void
    {
        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'test@example.com',
            'password' => 'Password1!',
        ]);

        $response->assertOk()
            ->assertJsonStructure([
                'success',
                'data' => ['token', 'token_type', 'expires_in', 'employee'],
            ])
            ->assertJson(['success' => true]);
    }

    /** @test UT-1.3 */
    public function test_login_with_wrong_password_returns_error(): void
    {
        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'test@example.com',
            'password' => 'WrongPassword1!',
        ]);

        $response->assertUnauthorized()
            ->assertJson([
                'success' => false,
                'error_code' => 'AUTH_INVALID_CREDENTIALS',
            ]);
    }

    /** @test UT-1.4 */
    public function test_login_with_nonexistent_email_returns_generic_error(): void
    {
        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'nobody@example.com',
            'password' => 'Password1!',
        ]);

        $response->assertUnauthorized()
            ->assertJson([
                'success' => false,
                'error_code' => 'AUTH_INVALID_CREDENTIALS',
            ]);
    }

    /** @test UT-1.6 */
    public function test_login_with_disabled_account(): void
    {
        $this->employee->update(['is_active' => false]);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'test@example.com',
            'password' => 'Password1!',
        ]);

        $response->assertForbidden()
            ->assertJson([
                'success' => false,
                'error_code' => 'AUTH_ACCOUNT_DISABLED',
            ]);
    }

    /** @test UT-1.7 */
    public function test_login_with_pending_account(): void
    {
        $this->employee->update(['is_approved' => false]);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'test@example.com',
            'password' => 'Password1!',
        ]);

        $response->assertForbidden()
            ->assertJson([
                'success' => false,
                'error_code' => 'AUTH_ACCOUNT_PENDING',
            ]);
    }

    /** @test UT-1.8 */
    public function test_account_locks_after_five_failed_attempts(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/v1/auth/login', [
                'email' => 'test@example.com',
                'password' => 'WrongPassword!',
            ]);
        }

        $this->employee->refresh();
        $this->assertEquals(5, $this->employee->failed_login_attempts);
        $this->assertNotNull($this->employee->locked_until);
        $this->assertTrue($this->employee->isLocked());
    }

    /** @test UT-1.5 */
    public function test_locked_account_cannot_login(): void
    {
        $this->employee->update([
            'locked_until' => now()->addMinutes(30),
            'failed_login_attempts' => 5,
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'test@example.com',
            'password' => 'Password1!',
        ]);

        $response->assertStatus(423)
            ->assertJson([
                'success' => false,
                'error_code' => 'AUTH_ACCOUNT_LOCKED',
            ]);
    }

    /** @test UT-1.13 */
    public function test_quick_login_works_in_non_production(): void
    {
        // Seed a demo user
        Employee::create([
            'branch_id' => $this->branch->branch_id,
            'employee_number' => '2026-0002',
            'first_name' => 'Maria',
            'last_name' => 'Demo',
            'email' => 'teller@demo.com',
            'password_hash' => Hash::make('password', ['rounds' => 12]),
            'role' => Role::TELLER->value,
            'mfa_enabled' => false,
            'is_active' => true,
            'is_approved' => true,
        ]);

        $response = $this->postJson('/api/v1/auth/quick-login', [
            'role' => 'TELLER',
        ]);

        $response->assertOk()
            ->assertJson(['success' => true])
            ->assertJsonStructure(['data' => ['token', 'employee']]);
    }

    /** @test FT-1.6 */
    public function test_registration_approval_login_flow(): void
    {
        // Register
        $response = $this->postJson('/api/v1/auth/register', [
            'first_name' => 'New',
            'last_name' => 'User',
            'email' => 'newuser@example.com',
            'password' => 'SecurePass1!',
            'password_confirmation' => 'SecurePass1!',
            'branch_id' => $this->branch->branch_id,
            'role' => 'TELLER',
        ]);

        $response->assertCreated();

        // Cannot login yet (pending)
        $loginResponse = $this->postJson('/api/v1/auth/login', [
            'email' => 'newuser@example.com',
            'password' => 'SecurePass1!',
        ]);

        $loginResponse->assertForbidden()
            ->assertJson(['error_code' => 'AUTH_ACCOUNT_PENDING']);
    }
}
