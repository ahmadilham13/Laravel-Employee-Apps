<?php

namespace Tests\Feature\Api\V1;

use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed roles & permissions
        $this->seed(RoleAndPermissionSeeder::class);
    }

    /**
     * Test login failure with wrong credentials.
     */
    public function test_api_login_fails_with_invalid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'employee@test.com',
            'password' => Hash::make('secretpassword'),
        ]);

        $response = $this->postJson('/api/v1/login', [
            'email' => 'employee@test.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertStatus(401)
            ->assertJson([
                'status' => 'error',
                'message' => 'Invalid email or password credentials.',
            ]);
    }

    /**
     * Test successful login returns token and user data.
     */
    public function test_api_login_succeeds(): void
    {
        $user = User::factory()->create([
            'email' => 'employee@test.com',
            'password' => Hash::make('secretpassword'),
        ]);
        $user->assignRole('employee');

        $response = $this->postJson('/api/v1/login', [
            'email' => 'employee@test.com',
            'password' => 'secretpassword',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'token',
                'user' => [
                    'id',
                    'name',
                    'email',
                    'roles',
                    'contract',
                ],
            ])
            ->assertJson([
                'status' => 'success',
                'user' => [
                    'email' => 'employee@test.com',
                ],
            ]);

        $this->assertCount(1, $user->fresh()->tokens);
    }

    /**
     * Test logout revokes token.
     */
    public function test_api_logout_revokes_token(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/v1/logout');

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'Successfully logged out and token revoked.',
            ]);

        $this->assertCount(0, $user->fresh()->tokens);
    }

    /**
     * Test accessing protected endpoints without a token fails.
     */
    public function test_api_protected_endpoints_require_token(): void
    {
        $response = $this->getJson('/api/v1/user');

        $response->assertStatus(401);
    }
}
