<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleAndPermissionSeeder::class);
    }

    private function createAuthUser(string $role = 'student'): User
    {
        $user = User::factory()->create([
            'first_name' => 'Test',
            'last_name' => 'User',
            'is_active' => true,
        ]);
        $user->assignRole($role);
        return $user;
    }

    // ─────────────────────────────────────────────────
    // Profile Update
    // ─────────────────────────────────────────────────

    public function test_user_can_update_profile(): void
    {
        $user = $this->createAuthUser();

        $response = $this->actingAs($user, 'sanctum')
            ->putJson('/api/v1/profile', [
                'first_name' => 'Updated',
                'last_name' => 'Name',
                'phone' => '+966512345678',
                'bio' => 'Test bio',
            ]);

        $response->assertStatus(200);

        $user->refresh();
        $this->assertEquals('Updated', $user->first_name);
        $this->assertEquals('Name', $user->last_name);
        $this->assertEquals('+966512345678', $user->phone);
        $this->assertEquals('Test bio', $user->bio);
    }

    public function test_unauthenticated_cannot_update_profile(): void
    {
        $response = $this->putJson('/api/v1/profile', [
            'first_name' => 'Test',
        ]);

        $response->assertStatus(401);
    }

    // ─────────────────────────────────────────────────
    // Password Change
    // ─────────────────────────────────────────────────

    public function test_user_can_change_password(): void
    {
        $user = $this->createAuthUser();

        $response = $this->actingAs($user, 'sanctum')
            ->putJson('/api/v1/profile/password', [
                'current_password' => 'password',
                'password' => 'NewPassword1!',
                'password_confirmation' => 'NewPassword1!',
            ]);

        $response->assertStatus(200);
    }

    public function test_change_password_fails_with_wrong_current(): void
    {
        $user = $this->createAuthUser();

        $response = $this->actingAs($user, 'sanctum')
            ->putJson('/api/v1/profile/password', [
                'current_password' => 'wrong_password',
                'password' => 'NewPassword1!',
                'password_confirmation' => 'NewPassword1!',
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['current_password']);
    }

    // ─────────────────────────────────────────────────
    // Avatar Upload
    // ─────────────────────────────────────────────────

    public function test_user_can_upload_avatar(): void
    {
        $user = $this->createAuthUser();

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/v1/profile/avatar', [
                'avatar' => \Illuminate\Http\UploadedFile::fake()->image('avatar.jpg', 200, 200),
            ]);

        $response->assertStatus(200);
    }
}
