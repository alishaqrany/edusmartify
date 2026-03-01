<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleAndPermissionSeeder::class);
    }

    private function createAdmin(): User
    {
        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole('super_admin');
        return $user;
    }

    private function createStudent(): User
    {
        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole('student');
        return $user;
    }

    // ─────────────────────────────────────────────────
    // List Users
    // ─────────────────────────────────────────────────

    public function test_admin_can_list_users(): void
    {
        $admin = $this->createAdmin();
        User::factory()->count(5)->create();

        $response = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/users');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    '*' => ['uuid', 'first_name', 'last_name', 'email'],
                ],
            ]);
    }

    public function test_student_cannot_list_users(): void
    {
        $student = $this->createStudent();

        $response = $this->actingAs($student, 'sanctum')
            ->getJson('/api/v1/users');

        $response->assertStatus(403);
    }

    public function test_unauthenticated_cannot_list_users(): void
    {
        $response = $this->getJson('/api/v1/users');
        $response->assertStatus(401);
    }

    // ─────────────────────────────────────────────────
    // Create User
    // ─────────────────────────────────────────────────

    public function test_admin_can_create_user(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/v1/users', [
                'first_name' => 'New',
                'last_name' => 'Teacher',
                'email' => 'newteacher@test.com',
                'password' => 'Password1!',
                'password_confirmation' => 'Password1!',
                'role' => 'teacher',
            ]);

        $response->assertStatus(201);

        $this->assertDatabaseHas('users', [
            'email' => 'newteacher@test.com',
        ]);
    }

    // ─────────────────────────────────────────────────
    // Show User
    // ─────────────────────────────────────────────────

    public function test_admin_can_view_user(): void
    {
        $admin = $this->createAdmin();
        $student = $this->createStudent();

        $response = $this->actingAs($admin, 'sanctum')
            ->getJson("/api/v1/users/{$student->uuid}");

        $response->assertStatus(200)
            ->assertJsonPath('data.uuid', $student->uuid);
    }

    // ─────────────────────────────────────────────────
    // Update User
    // ─────────────────────────────────────────────────

    public function test_admin_can_update_user(): void
    {
        $admin = $this->createAdmin();
        $student = $this->createStudent();

        $response = $this->actingAs($admin, 'sanctum')
            ->putJson("/api/v1/users/{$student->uuid}", [
                'first_name' => 'Updated',
                'last_name' => 'Student',
                'email' => $student->email,
            ]);

        $response->assertStatus(200);
        $student->refresh();
        $this->assertEquals('Updated', $student->first_name);
    }

    // ─────────────────────────────────────────────────
    // Delete User
    // ─────────────────────────────────────────────────

    public function test_admin_can_delete_user(): void
    {
        $admin = $this->createAdmin();
        $student = $this->createStudent();

        $response = $this->actingAs($admin, 'sanctum')
            ->deleteJson("/api/v1/users/{$student->uuid}");

        $response->assertStatus(200);
        $this->assertSoftDeleted('users', ['id' => $student->id]);
    }

    public function test_student_cannot_delete_user(): void
    {
        $student = $this->createStudent();
        $otherUser = User::factory()->create();

        $response = $this->actingAs($student, 'sanctum')
            ->deleteJson("/api/v1/users/{$otherUser->uuid}");

        $response->assertStatus(403);
    }

    // ─────────────────────────────────────────────────
    // Filter Users
    // ─────────────────────────────────────────────────

    public function test_admin_can_filter_users_by_role(): void
    {
        $admin = $this->createAdmin();
        User::factory()->count(3)->create()->each(fn($u) => $u->assignRole('student'));
        User::factory()->count(2)->create()->each(fn($u) => $u->assignRole('teacher'));

        $response = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/users?role=teacher');

        $response->assertStatus(200);
        $data = $response->json('data');
        $this->assertCount(2, $data);
    }

    public function test_admin_can_search_users(): void
    {
        $admin = $this->createAdmin();
        User::factory()->create(['first_name' => 'SearchMe', 'last_name' => 'Test']);

        $response = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/users?search=SearchMe');

        $response->assertStatus(200);
        $data = $response->json('data');
        $this->assertGreaterThanOrEqual(1, count($data));
    }
}
