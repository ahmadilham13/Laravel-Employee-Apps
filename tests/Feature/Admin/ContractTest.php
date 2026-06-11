<?php

namespace Tests\Feature\Admin;

use App\Models\Contract;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContractTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;

    protected User $employeeUser;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed roles and permissions
        $this->seed(RoleAndPermissionSeeder::class);

        // Retrieve the seeded admin user
        $this->adminUser = User::where('email', 'admin@employee.com')->first();

        // Create a basic employee user
        $this->employeeUser = User::factory()->create();
        $this->employeeUser->assignRole('employee');
    }

    /**
     * Unauthenticated user is redirected to login.
     */
    public function test_unauthenticated_user_cannot_access_contracts(): void
    {
        $response = $this->get(route('admin.contracts.index'));
        $response->assertRedirect(route('login'));
    }

    /**
     * Employee cannot access contract management.
     */
    public function test_employee_cannot_access_contracts(): void
    {
        $response = $this->actingAs($this->employeeUser)->get(route('admin.contracts.index'));
        $response->assertStatus(403);
    }

    /**
     * Admin can view contracts list.
     */
    public function test_admin_can_view_contracts_index(): void
    {
        $contract = Contract::factory()->create([
            'name' => 'Test Custom Contract',
        ]);

        $response = $this->actingAs($this->adminUser)->get(route('admin.contracts.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.contracts.index');
        $response->assertSee('Test Custom Contract');
    }

    /**
     * Admin can view create contract form.
     */
    public function test_admin_can_view_create_contract_form(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('admin.contracts.create'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.contracts.create');
    }

    /**
     * Admin can store a contract.
     */
    public function test_admin_can_store_contract(): void
    {
        $response = $this->actingAs($this->adminUser)->post(route('admin.contracts.store'), [
            'name' => 'New Awesome Contract',
            'work_type' => 'WFA',
            'checkin_start' => '09:00',
            'checkin_end' => '09:30',
            'checkout_time' => '18:00',
            'working_hours_per_day' => 480,
        ]);

        $response->assertRedirect(route('admin.contracts.index'));
        $response->assertSessionHas('success', 'Contract created successfully.');

        $this->assertDatabaseHas('contracts', [
            'name' => 'New Awesome Contract',
            'work_type' => 'WFA',
            'checkin_start' => '09:00:00',
            'checkin_end' => '09:30:00',
            'checkout_time' => '18:00:00',
            'working_hours_per_day' => 480,
        ]);
    }

    /**
     * Admin can view edit contract form.
     */
    public function test_admin_can_view_edit_contract_form(): void
    {
        $contract = Contract::factory()->create();

        $response = $this->actingAs($this->adminUser)->get(route('admin.contracts.edit', $contract->id));

        $response->assertStatus(200);
        $response->assertViewIs('admin.contracts.edit');
        $response->assertViewHas('contract');
    }

    /**
     * Admin can update contract.
     */
    public function test_admin_can_update_contract(): void
    {
        $contract = Contract::factory()->create([
            'name' => 'Old Contract Name',
        ]);

        $response = $this->actingAs($this->adminUser)->put(route('admin.contracts.update', $contract->id), [
            'name' => 'Updated Contract Name',
            'work_type' => 'WFH',
            'checkin_start' => '08:30',
            'checkin_end' => '09:00',
            'checkout_time' => '17:30',
            'working_hours_per_day' => 480,
        ]);

        $response->assertRedirect(route('admin.contracts.index'));
        $response->assertSessionHas('success', 'Contract updated successfully.');

        $this->assertDatabaseHas('contracts', [
            'id' => $contract->id,
            'name' => 'Updated Contract Name',
            'work_type' => 'WFH',
            'checkin_start' => '08:30:00',
            'checkin_end' => '09:00:00',
            'checkout_time' => '17:30:00',
            'working_hours_per_day' => 480,
        ]);
    }

    /**
     * Admin can delete an unassigned contract.
     */
    public function test_admin_can_delete_unassigned_contract(): void
    {
        $contract = Contract::factory()->create();

        $response = $this->actingAs($this->adminUser)->delete(route('admin.contracts.destroy', $contract->id));

        $response->assertRedirect(route('admin.contracts.index'));
        $response->assertSessionHas('success', 'Contract deleted successfully.');

        $this->assertDatabaseMissing('contracts', [
            'id' => $contract->id,
        ]);
    }

    /**
     * Admin cannot delete an assigned contract.
     */
    public function test_admin_cannot_delete_assigned_contract(): void
    {
        $contract = Contract::factory()->create();

        // Assign user to contract
        $user = User::factory()->create([
            'contract_id' => $contract->id,
        ]);

        $response = $this->actingAs($this->adminUser)->delete(route('admin.contracts.destroy', $contract->id));

        $response->assertRedirect(route('admin.contracts.index'));
        $response->assertSessionHas('error');
        $this->assertStringContainsString('Cannot delete contract', session('error'));

        $this->assertDatabaseHas('contracts', [
            'id' => $contract->id,
        ]);
    }
}
