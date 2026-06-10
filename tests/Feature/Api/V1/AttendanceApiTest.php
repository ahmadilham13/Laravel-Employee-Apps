<?php

namespace Tests\Feature\Api\V1;

use App\Models\Attendance;
use App\Models\Contract;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AttendanceApiTest extends TestCase
{
    use RefreshDatabase;

    protected User $employeeUser;

    protected Contract $wfoContract;

    protected Contract $wfhContract;

    protected string $token;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed roles, settings, and contracts
        $this->seed(RoleAndPermissionSeeder::class);

        $this->wfoContract = Contract::where('name', 'WFO Standard Shift')->first();
        $this->wfhContract = Contract::where('name', 'WFH Flexible Shift')->first();

        // Setup authenticated employee user
        $this->employeeUser = User::factory()->create([
            'contract_id' => $this->wfoContract->id,
        ]);
        $this->employeeUser->assignRole('employee');
        $this->token = $this->employeeUser->createToken('test-token')->plainTextToken;
    }

    /**
     * Test me details returns UserResource formatted JSON.
     */
    public function test_api_user_endpoint_returns_user_info(): void
    {
        $response = $this->withHeader('Authorization', 'Bearer '.$this->token)
            ->getJson('/api/v1/user');

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'data' => [
                    'id' => $this->employeeUser->id,
                    'email' => $this->employeeUser->email,
                    'contract' => [
                        'id' => $this->wfoContract->id,
                        'work_type' => 'WFO',
                    ],
                ],
            ]);
    }

    /**
     * WFO Check-in inside radius succeeds.
     */
    public function test_api_wfo_checkin_success_within_radius(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-06-10 08:05:00'));

        $response = $this->withHeader('Authorization', 'Bearer '.$this->token)
            ->postJson('/api/v1/attendance/checkin', [
                'latitude' => -6.200100, // Close to office
                'longitude' => 106.816700,
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'Checked in successfully.',
                'data' => [
                    'checkin_status' => 'ontime',
                    'checkin_latitude' => -6.200100,
                ],
            ]);
    }

    /**
     * WFO Check-in outside radius fails.
     */
    public function test_api_wfo_checkin_fails_outside_radius(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-06-10 08:05:00'));

        $response = $this->withHeader('Authorization', 'Bearer '.$this->token)
            ->postJson('/api/v1/attendance/checkin', [
                'latitude' => -6.917464, // Bandung
                'longitude' => 107.619122,
            ]);

        $response->assertStatus(400)
            ->assertJson([
                'status' => 'error',
            ]);

        $this->assertStringContainsString('outside the allowed office radius', $response->json('message'));
    }

    /**
     * WFH Check-in bypasses geofence check.
     */
    public function test_api_wfh_checkin_bypasses_radius_check(): void
    {
        $this->employeeUser->update(['contract_id' => $this->wfhContract->id]);
        Carbon::setTestNow(Carbon::parse('2026-06-10 08:05:00'));

        $response = $this->withHeader('Authorization', 'Bearer '.$this->token)
            ->postJson('/api/v1/attendance/checkin', [
                'latitude' => -6.917464, // Far away
                'longitude' => 107.619122,
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'data' => [
                    'checkin_status' => 'ontime',
                    'checkin_latitude' => -6.917464,
                ],
            ]);
    }

    /**
     * Early check-out requires reason.
     */
    public function test_api_early_checkout_requires_reason(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-06-10 08:05:00'));

        // Check in first
        $this->employeeUser->attendances()->create([
            'date' => '2026-06-10',
            'checkin_time' => '08:05:00',
            'checkin_latitude' => -6.200000,
            'checkin_longitude' => 106.816666,
            'checkin_status' => 'ontime',
        ]);

        // Attempt early checkout without reason at 15:00 (WFO checkout is 17:00)
        Carbon::setTestNow(Carbon::parse('2026-06-10 15:00:00'));

        $response = $this->withHeader('Authorization', 'Bearer '.$this->token)
            ->postJson('/api/v1/attendance/checkout', [
                'latitude' => -6.200000,
                'longitude' => 106.816666,
            ]);

        $response->assertStatus(400)
            ->assertJson([
                'status' => 'error',
                'message' => 'Reason for early checkout is required.',
            ]);

        // Request with reason
        $response = $this->withHeader('Authorization', 'Bearer '.$this->token)
            ->postJson('/api/v1/attendance/checkout', [
                'latitude' => -6.200000,
                'longitude' => 106.816666,
                'early_leaving_reason' => 'Going to dentist',
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'data' => [
                    'checkout_status' => 'early_leaving',
                    'early_leaving_reason' => 'Going to dentist',
                ],
            ]);
    }

    /**
     * Normal check-out succeeds.
     */
    public function test_api_normal_checkout_success(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-06-10 08:05:00'));

        // Check in
        $this->employeeUser->attendances()->create([
            'date' => '2026-06-10',
            'checkin_time' => '08:05:00',
            'checkin_latitude' => -6.200000,
            'checkin_longitude' => 106.816666,
            'checkin_status' => 'ontime',
        ]);

        // Checkout at 17:05 (shift ends at 17:00)
        Carbon::setTestNow(Carbon::parse('2026-06-10 17:05:00'));

        $response = $this->withHeader('Authorization', 'Bearer '.$this->token)
            ->postJson('/api/v1/attendance/checkout', [
                'latitude' => -6.200000,
                'longitude' => 106.816666,
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'data' => [
                    'checkout_status' => 'normal',
                    'early_leaving_reason' => null,
                ],
            ]);
    }

    /**
     * Retrieve paginated history logs.
     */
    public function test_api_logs_endpoint_paginates_attendances(): void
    {
        // Create multiple attendance records
        $this->employeeUser->attendances()->create([
            'date' => '2026-06-08',
            'checkin_time' => '08:05:00',
            'checkin_status' => 'ontime',
        ]);
        $this->employeeUser->attendances()->create([
            'date' => '2026-06-09',
            'checkin_time' => '08:05:00',
            'checkin_status' => 'ontime',
        ]);

        $response = $this->withHeader('Authorization', 'Bearer '.$this->token)
            ->getJson('/api/v1/attendance/logs?per_page=1');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'data' => [
                    '*' => [
                        'id',
                        'date',
                        'checkin_time',
                        'checkin_status',
                    ],
                ],
                'pagination' => [
                    'current_page',
                    'last_page',
                    'per_page',
                    'total',
                ],
            ])
            ->assertJson([
                'status' => 'success',
                'pagination' => [
                    'current_page' => 1,
                    'per_page' => 1,
                    'total' => 2,
                ],
            ]);
    }
}
