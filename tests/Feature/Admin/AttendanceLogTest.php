<?php

namespace Tests\Feature\Admin;

use App\Models\Attendance;
use App\Models\Contract;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceLogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed roles and permissions
        $this->seed(RoleAndPermissionSeeder::class);
    }

    /**
     * Unauthenticated users are redirected to login.
     */
    public function test_unauthenticated_user_cannot_access_attendance_logs(): void
    {
        $response = $this->get(route('admin.attendance-logs.index'));
        $response->assertRedirect(route('login'));
    }

    /**
     * Users without 'manage-attendance' permission get 403 Forbidden.
     */
    public function test_unauthorized_user_cannot_access_attendance_logs(): void
    {
        $user = User::factory()->create();
        $user->assignRole('employee'); // Has only 'view-attendance'

        $response = $this->actingAs($user)->get(route('admin.attendance-logs.index'));
        $response->assertStatus(403);
    }

    /**
     * Authorized users (e.g. manager) can view attendance logs list.
     */
    public function test_authorized_user_can_access_attendance_logs_list(): void
    {
        $user = User::factory()->create();
        $user->assignRole('manager'); // Has 'manage-attendance'

        $response = $this->actingAs($user)->get(route('admin.attendance-logs.index'));
        $response->assertStatus(200);
        $response->assertViewIs('admin.attendances.index');
        $response->assertViewHas('attendances');
    }

    /**
     * Authorized users can view attendance logs calendar grid.
     */
    public function test_authorized_user_can_access_attendance_logs_calendar(): void
    {
        $user = User::factory()->create();
        $user->assignRole('manager'); // Has 'manage-attendance'

        // Create at least one user with contract and attendance to avoid empty view state error
        $contract = Contract::first();
        $employee = User::factory()->create(['contract_id' => $contract->id]);
        Attendance::factory()->create([
            'user_id' => $employee->id,
            'date' => now()->toDateString(),
        ]);

        $response = $this->actingAs($user)->get(route('admin.attendance-logs.index', ['view' => 'calendar']));
        $response->assertStatus(200);
        $response->assertViewIs('admin.attendances.calendar');
        $response->assertViewHas('employees');
        $response->assertViewHas('monthInput');
    }

    /**
     * Calendar view month filters successfully.
     */
    public function test_calendar_view_filters_month_correctly(): void
    {
        $user = User::factory()->create();
        $user->assignRole('manager');

        $contract = Contract::first();
        $employee = User::factory()->create(['contract_id' => $contract->id]);
        Attendance::factory()->create([
            'user_id' => $employee->id,
            'date' => '2026-05-15',
        ]);

        // Access calendar view for May 2026
        $response = $this->actingAs($user)->get(route('admin.attendance-logs.index', [
            'view' => 'calendar',
            'month' => '2026-05',
        ]));

        $response->assertStatus(200);
        $response->assertViewHas('monthInput', '2026-05');
        $response->assertViewHas('daysInMonth', 31);
    }

    /**
     * Calendar view only lists employees with contracts AND attendance history.
     */
    public function test_calendar_view_only_shows_users_with_contracts_and_attendance_history(): void
    {
        $manager = User::factory()->create();
        $manager->assignRole('manager');

        $contract = Contract::first();

        // 1. Employee with contract and attendance history (Should be shown)
        $employee1 = User::factory()->create(['name' => 'Shown Employee', 'contract_id' => $contract->id]);
        Attendance::factory()->create([
            'user_id' => $employee1->id,
            'date' => now()->toDateString(),
        ]);

        // 2. Employee with contract but no attendance history (Should be hidden)
        $employee2 = User::factory()->create(['name' => 'No Attendance Employee', 'contract_id' => $contract->id]);

        // 3. Employee with no contract but with attendance history (Should be hidden)
        $employee3 = User::factory()->create(['name' => 'No Contract Employee', 'contract_id' => null]);
        // Force attendance insertion without checking validation rules
        Attendance::insert([
            'user_id' => $employee3->id,
            'date' => now()->toDateString(),
            'checkin_time' => '08:00:00',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->actingAs($manager)->get(route('admin.attendance-logs.index', ['view' => 'calendar']));
        $response->assertStatus(200);

        $employees = $response->viewData('employees');
        $this->assertCount(1, $employees);
        $this->assertEquals('Shown Employee', $employees->first()->name);
    }
}
