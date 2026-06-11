<?php

namespace Tests\Feature\Employee;

use App\Models\Attendance;
use App\Models\Contract;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkingHoursCalculationTest extends TestCase
{
    use RefreshDatabase;

    private User $employeeUser;
    private Contract $contract;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(\Database\Seeders\RoleAndPermissionSeeder::class);

        Setting::updateOrCreate(['key' => 'office_latitude'], ['value' => '-6.200000']);
        Setting::updateOrCreate(['key' => 'office_longitude'], ['value' => '106.816666']);
        Setting::updateOrCreate(['key' => 'office_radius'], ['value' => '1000']);

        $this->contract = Contract::create([
            'name' => 'WFO Regular',
            'work_type' => 'WFO',
            'checkin_start' => '06:00:00',
            'checkin_end' => '08:00:00',
            'checkout_time' => '17:00:00',
            'working_hours_per_day' => 480, // 8 hours
            'break_start' => '12:00:00',
            'break_end' => '13:00:00',
        ]);

        $this->employeeUser = User::factory()->create([
            'contract_id' => $this->contract->id,
        ]);
        $this->employeeUser->assignRole('employee');
    }

    public function test_calculate_normal_working_hours_with_break(): void
    {
        // Check in at 08:00
        $this->travelTo(now()->setTime(8, 0));
        $this->actingAs($this->employeeUser)->post(route('attendance.checkin'), [
            'latitude' => -6.200000,
            'longitude' => 106.816666,
        ]);

        // Check out at 17:00 (9 hours total duration, minus 1 hour break = 8 hours / 480 minutes)
        $this->travelTo(now()->setTime(17, 0));
        $response = $this->actingAs($this->employeeUser)->post(route('attendance.checkout'), [
            'latitude' => -6.200000,
            'longitude' => 106.816666,
        ]);

        $response->assertSessionHas('success', 'Checked out successfully.');

        $this->assertDatabaseHas('attendances', [
            'user_id' => $this->employeeUser->id,
            'work_duration_minutes' => 480,
            'overtime_minutes' => 0,
            'deficit_minutes' => 0,
        ]);
    }

    public function test_calculate_overtime_working_hours(): void
    {
        // Check in at 08:00
        $this->travelTo(now()->setTime(8, 0));
        $this->actingAs($this->employeeUser)->post(route('attendance.checkin'), [
            'latitude' => -6.200000,
            'longitude' => 106.816666,
        ]);

        // Check out at 19:00 (11 hours total, minus 1 hour break = 10 hours / 600 minutes)
        $this->travelTo(now()->setTime(19, 0));
        $response = $this->actingAs($this->employeeUser)->post(route('attendance.checkout'), [
            'latitude' => -6.200000,
            'longitude' => 106.816666,
        ]);

        $response->assertSessionHas('success', 'Checked out successfully.');

        $this->assertDatabaseHas('attendances', [
            'user_id' => $this->employeeUser->id,
            'work_duration_minutes' => 600,
            'overtime_minutes' => 120, // 2 hours overtime
            'deficit_minutes' => 0,
        ]);
    }

    public function test_calculate_deficit_working_hours(): void
    {
        // Check in at 08:00
        $this->travelTo(now()->setTime(8, 0));
        $this->actingAs($this->employeeUser)->post(route('attendance.checkin'), [
            'latitude' => -6.200000,
            'longitude' => 106.816666,
        ]);

        // Check out at 15:00 (7 hours total, minus 1 hour break = 6 hours / 360 minutes)
        $this->travelTo(now()->setTime(15, 0));
        $response = $this->actingAs($this->employeeUser)->post(route('attendance.checkout'), [
            'latitude' => -6.200000,
            'longitude' => 106.816666,
            'early_leaving_reason' => 'Sakit',
        ]);

        $response->assertSessionHas('success', 'Checked out successfully.');

        $this->assertDatabaseHas('attendances', [
            'user_id' => $this->employeeUser->id,
            'work_duration_minutes' => 360,
            'overtime_minutes' => 0,
            'deficit_minutes' => 120, // 2 hours deficit
        ]);
    }

    public function test_calculate_no_break_overlap(): void
    {
        // Check in at 13:00 (after break)
        $this->travelTo(now()->setTime(13, 0));
        $this->actingAs($this->employeeUser)->post(route('attendance.checkin'), [
            'latitude' => -6.200000,
            'longitude' => 106.816666,
        ]);

        // Check out at 17:00 (4 hours total, 0 break overlap = 4 hours / 240 minutes)
        $this->travelTo(now()->setTime(17, 0));
        $response = $this->actingAs($this->employeeUser)->post(route('attendance.checkout'), [
            'latitude' => -6.200000,
            'longitude' => 106.816666,
        ]);

        $response->assertSessionHas('success', 'Checked out successfully.');

        $this->assertDatabaseHas('attendances', [
            'user_id' => $this->employeeUser->id,
            'work_duration_minutes' => 240,
            'overtime_minutes' => 0,
            'deficit_minutes' => 240, // 4 hours deficit since 480 is expected
        ]);
    }
}
