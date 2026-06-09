<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RolePermissionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed roles and permissions for each test
        $this->seed(RoleAndPermissionSeeder::class);
    }

    /**
     * Unauthenticated users are redirected to login.
     */
    public function test_unauthenticated_user_cannot_access_admin_users(): void
    {
        $response = $this->get(route('admin.users.index'));

        $response->assertRedirect(route('login'));
    }

    /**
     * Users without 'view-users' permission get 403 Forbidden.
     */
    public function test_unauthorized_user_cannot_access_user_management(): void
    {
        $user = User::factory()->create();
        $user->assignRole('employee'); // Only has view-attendance

        $response = $this->actingAs($user)->get(route('admin.users.index'));

        $response->assertStatus(403);
    }

    /**
     * Authorized users (e.g. manager) can view user management.
     */
    public function test_manager_user_can_access_user_management(): void
    {
        $user = User::factory()->create();
        $user->assignRole('manager'); // Has view-users, view-attendance, manage-attendance

        $response = $this->actingAs($user)->get(route('admin.users.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.users.index');
    }

    /**
     * Admin/Super-admin can access all admin views.
     */
    public function test_super_admin_can_access_everything(): void
    {
        $superAdmin = User::where('email', 'admin@employee.com')->first();

        $response = $this->actingAs($superAdmin)->get(route('admin.users.index'));
        $response->assertStatus(200);

        $response = $this->actingAs($superAdmin)->get(route('admin.roles.index'));
        $response->assertStatus(200);

        $response = $this->actingAs($superAdmin)->get(route('admin.permissions.index'));
        $response->assertStatus(200);
    }

    /**
     * Super Admin can assign permissions to roles and create roles.
     */
    public function test_super_admin_can_create_role(): void
    {
        $superAdmin = User::where('email', 'admin@employee.com')->first();

        $response = $this->actingAs($superAdmin)->post(route('admin.roles.store'), [
            'name' => 'Supervisor',
            'permissions' => ['view-attendance', 'manage-attendance'],
        ]);

        $response->assertRedirect(route('admin.roles.index'));
        $this->assertDatabaseHas('roles', ['name' => 'Supervisor']);

        $role = Role::findByName('Supervisor', 'web');
        $this->assertTrue($role->hasPermissionTo('view-attendance'));
        $this->assertTrue($role->hasPermissionTo('manage-attendance'));
    }
}
