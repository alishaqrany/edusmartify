<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed roles and permissions
        $this->seed(\Database\Seeders\RoleAndPermissionSeeder::class);
    }

    // ─────────────────────────────────────────────────
    // Registration Tests
    // ─────────────────────────────────────────────────

    public function test_user_can_register_as_student(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'first_name' => 'أحمد',
            'last_name' => 'محمد',
            'email' => 'ahmed@test.com',
            'password' => 'Password1!',
            'password_confirmation' => 'Password1!',
            'role' => 'student',
            'device_name' => 'test',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'user' => ['uuid', 'first_name', 'last_name', 'full_name', 'email', 'role', 'roles'],
                    'token',
                ],
            ]);

        $this->assertDatabaseHas('users', [
            'email' => 'ahmed@test.com',
            'first_name' => 'أحمد',
            'last_name' => 'محمد',
        ]);

        $user = User::where('email', 'ahmed@test.com')->first();
        $this->assertTrue($user->hasRole('student'));
    }

    public function test_user_can_register_as_teacher(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'first_name' => 'سارة',
            'last_name' => 'علي',
            'email' => 'sara@test.com',
            'password' => 'Password1!',
            'password_confirmation' => 'Password1!',
            'role' => 'teacher',
            'device_name' => 'test',
        ]);

        $response->assertStatus(201);
        $user = User::where('email', 'sara@test.com')->first();
        $this->assertTrue($user->hasRole('teacher'));
    }

    public function test_user_can_register_as_parent(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'first_name' => 'خالد',
            'last_name' => 'عمر',
            'email' => 'khaled@test.com',
            'password' => 'Password1!',
            'password_confirmation' => 'Password1!',
            'role' => 'parent',
            'device_name' => 'test',
        ]);

        $response->assertStatus(201);
        $user = User::where('email', 'khaled@test.com')->first();
        $this->assertTrue($user->hasRole('parent'));
    }

    public function test_registration_fails_with_invalid_data(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'first_name' => '',
            'email' => 'not-an-email',
            'password' => '123',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['first_name', 'last_name', 'email', 'password']);
    }

    public function test_registration_fails_with_duplicate_email(): void
    {
        User::factory()->create(['email' => 'existing@test.com']);

        $response = $this->postJson('/api/v1/auth/register', [
            'first_name' => 'Test',
            'last_name' => 'User',
            'email' => 'existing@test.com',
            'password' => 'Password1!',
            'password_confirmation' => 'Password1!',
            'role' => 'student',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_registration_rejects_admin_role(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'first_name' => 'Hacker',
            'last_name' => 'Test',
            'email' => 'hacker@test.com',
            'password' => 'Password1!',
            'password_confirmation' => 'Password1!',
            'role' => 'super_admin',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['role']);
    }

    // ─────────────────────────────────────────────────
    // Login Tests
    // ─────────────────────────────────────────────────

    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'user@test.com',
            'password' => Hash::make('Password1!'),
            'is_active' => true,
        ]);
        $user->assignRole('student');

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'user@test.com',
            'password' => 'Password1!',
            'device_name' => 'phpunit',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'user' => ['uuid', 'first_name', 'last_name', 'email', 'role'],
                    'token',
                ],
            ]);
    }

    public function test_login_fails_with_invalid_password(): void
    {
        User::factory()->create([
            'email' => 'user@test.com',
            'password' => Hash::make('Password1!'),
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'user@test.com',
            'password' => 'WrongPassword!',
        ]);

        $response->assertStatus(401);
    }

    public function test_login_fails_with_nonexistent_email(): void
    {
        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'noone@test.com',
            'password' => 'Password1!',
        ]);

        $response->assertStatus(401);
    }

    public function test_login_fails_for_inactive_user(): void
    {
        $user = User::factory()->create([
            'email' => 'inactive@test.com',
            'password' => Hash::make('Password1!'),
            'is_active' => false,
        ]);
        $user->assignRole('student');

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'inactive@test.com',
            'password' => 'Password1!',
        ]);

        $response->assertStatus(403);
    }

    // ─────────────────────────────────────────────────
    // Me / Logout Tests
    // ─────────────────────────────────────────────────

    public function test_authenticated_user_can_get_own_info(): void
    {
        $user = User::factory()->create();
        $user->assignRole('student');

        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/auth/me');

        $response->assertStatus(200)
            ->assertJsonPath('data.uuid', $user->uuid)
            ->assertJsonPath('data.email', $user->email);
    }

    public function test_unauthenticated_user_cannot_get_me(): void
    {
        $response = $this->getJson('/api/v1/auth/me');
        $response->assertStatus(401);
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/v1/auth/logout');

        $response->assertStatus(200);
    }

    // ─────────────────────────────────────────────────
    // Password Reset Tests
    // ─────────────────────────────────────────────────

    public function test_forgot_password_accepts_valid_email(): void
    {
        \Illuminate\Support\Facades\Notification::fake();

        User::factory()->create(['email' => 'forgot@test.com']);

        $response = $this->postJson('/api/v1/auth/forgot-password', [
            'email' => 'forgot@test.com',
        ]);

        $response->assertStatus(200);
    }

    public function test_forgot_password_fails_with_unknown_email(): void
    {
        $response = $this->postJson('/api/v1/auth/forgot-password', [
            'email' => 'unknown@test.com',
        ]);

        $response->assertStatus(422);
    }

    // ─────────────────────────────────────────────────
    // Health Check
    // ─────────────────────────────────────────────────

    public function test_health_check_returns_ok(): void
    {
        $response = $this->getJson('/api/v1/health');

        $response->assertStatus(200)
            ->assertJsonPath('data.status', 'ok');
    }
}
