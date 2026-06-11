<?php

namespace Tests\Feature\Employee;

use App\Models\Attendance;
use App\Models\Contract;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardCalendarTest extends TestCase
{
    use RefreshDatabase;

    protected User $employeeUser;

    protected Contract $wfoContract;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed roles, permissions, settings, and default contracts
        $this->seed(RoleAndPermissionSeeder::class);

        // Fetch seeded WFO contract
        $this->wfoContract = Contract::where('name', 'WFO Standard Shift')->first();

        // Create an employee user
        $this->employeeUser = User::factory()->create();
        $this->employeeUser->assignRole('employee');
    }

    public function test_user_without_contract_and_without_history_does_not_see_calendar(): void
    {
        $this->employeeUser->update(['contract_id' => null]);

        $response = $this->actingAs($this->employeeUser)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertDontSee('Personal Attendance Calendar');
    }

    public function test_user_with_contract_but_without_history_does_not_see_calendar(): void
    {
        $this->employeeUser->update(['contract_id' => $this->wfoContract->id]);

        $response = $this->actingAs($this->employeeUser)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertDontSee('Personal Attendance Calendar');
    }

    public function test_user_with_contract_and_with_history_sees_calendar(): void
    {
        $this->employeeUser->update(['contract_id' => $this->wfoContract->id]);

        // Create an attendance record
        Attendance::create([
            'user_id' => $this->employeeUser->id,
            'date' => '2026-06-10',
            'checkin_time' => '08:05:00',
            'checkin_latitude' => -6.200000,
            'checkin_longitude' => 106.816666,
            'checkin_status' => 'ontime',
        ]);

        $response = $this->actingAs($this->employeeUser)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Personal Attendance Calendar');
        $response->assertSee('Track your monthly attendance status and check-in/out times.');
    }

    public function test_user_can_filter_calendar_by_month(): void
    {
        $this->employeeUser->update(['contract_id' => $this->wfoContract->id]);

        // Create attendance records in June and May
        Attendance::create([
            'user_id' => $this->employeeUser->id,
            'date' => '2026-06-10',
            'checkin_time' => '08:05:00',
            'checkin_latitude' => -6.200000,
            'checkin_longitude' => 106.816666,
            'checkin_status' => 'ontime',
        ]);

        Attendance::create([
            'user_id' => $this->employeeUser->id,
            'date' => '2026-05-15',
            'checkin_time' => '08:10:00',
            'checkin_latitude' => -6.200000,
            'checkin_longitude' => 106.816666,
            'checkin_status' => 'ontime',
        ]);

        // Request with June filter
        $response = $this->actingAs($this->employeeUser)->get(route('dashboard', ['month' => '2026-06']));
        $response->assertStatus(200);
        $response->assertSee('Personal Attendance Calendar');
        $response->assertSee('08:05');
        $response->assertDontSee('08:10');

        // Request with May filter
        $response = $this->actingAs($this->employeeUser)->get(route('dashboard', ['month' => '2026-05']));
        $response->assertStatus(200);
        $response->assertSee('08:10');
        $response->assertDontSee('08:05');
    }
}
