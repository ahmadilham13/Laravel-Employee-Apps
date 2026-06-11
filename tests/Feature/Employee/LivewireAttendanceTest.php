<?php

namespace Tests\Feature\Employee;

use App\Models\Contract;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Livewire\Livewire;
use Tests\TestCase;

class LivewireAttendanceTest extends TestCase
{
    use RefreshDatabase;

    protected User $employeeUser;

    protected Contract $wfoContract;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleAndPermissionSeeder::class);

        $this->wfoContract = Contract::where('name', 'WFO Standard Shift')->first();
        $this->employeeUser = User::factory()->create([
            'contract_id' => $this->wfoContract->id,
        ]);
        $this->employeeUser->assignRole('employee');
    }

    public function test_component_renders_successfully(): void
    {
        $this->actingAs($this->employeeUser);

        Livewire::test('attendance-panel')
            ->assertStatus(200)
            ->assertSee('Shift Clock')
            ->assertSee('My Work Schedule');
    }

    public function test_can_checkin_via_livewire(): void
    {
        $this->actingAs($this->employeeUser);
        Carbon::setTestNow(Carbon::parse('2026-06-10 08:05:00'));

        Livewire::test('attendance-panel')
            ->call('checkin', -6.200100, 106.816700)
            ->assertSet('errorMessage', '')
            ->assertSet('successMessage', 'Checked in successfully.');

        $this->assertDatabaseHas('attendances', [
            'user_id' => $this->employeeUser->id,
            'date' => '2026-06-10',
            'checkin_status' => 'ontime',
        ]);
    }

    public function test_cannot_checkin_outside_radius(): void
    {
        $this->actingAs($this->employeeUser);
        Carbon::setTestNow(Carbon::parse('2026-06-10 08:05:00'));

        Livewire::test('attendance-panel')
            ->call('checkin', -6.917464, 107.619122)
            ->assertSet('successMessage', '')
            ->assertSee('outside the allowed office radius');

        $this->assertDatabaseMissing('attendances', [
            'user_id' => $this->employeeUser->id,
            'date' => '2026-06-10',
        ]);
    }
}
