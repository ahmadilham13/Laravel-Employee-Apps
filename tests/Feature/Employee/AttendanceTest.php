<?php

namespace Tests\Feature\Employee;

use App\Models\Attendance;
use App\Models\Contract;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    protected User $employeeUser;

    protected Contract $wfoContract;

    protected Contract $wfhContract;

    protected Contract $wfaContract;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed roles, permissions, settings, and default contracts
        $this->seed(RoleAndPermissionSeeder::class);

        // Fetch seeded contracts
        $this->wfoContract = Contract::where('name', 'WFO Standard Shift')->first();
        $this->wfhContract = Contract::where('name', 'WFH Flexible Shift')->first();
        $this->wfaContract = Contract::where('name', 'WFA Any Location Shift')->first();

        // Create an employee user and assign the role
        $this->employeeUser = User::factory()->create();
        $this->employeeUser->assignRole('employee');
    }

    /**
     * Unauthenticated user is redirected to login.
     */
    public function test_unauthenticated_user_cannot_access_attendance(): void
    {
        $response = $this->get(route('attendance.index'));
        $response->assertRedirect(route('login'));
    }

    /**
     * Employee cannot check in without contract assigned.
     */
    public function test_user_cannot_checkin_without_contract(): void
    {
        $this->employeeUser->update(['contract_id' => null]);

        $response = $this->actingAs($this->employeeUser)->post(route('attendance.checkin'), [
            'latitude' => -6.200000,
            'longitude' => 106.816666,
        ]);

        $response->assertRedirect(route('attendance.index'));
        $response->assertSessionHas('error', 'You do not have an active work contract assigned. Please contact the administrator.');
    }

    /**
     * Successful check-in for WFO contract within allowed coordinates/radius.
     */
    public function test_wfo_checkin_success_within_radius(): void
    {
        $this->employeeUser->update(['contract_id' => $this->wfoContract->id]);

        // Freeze time within check-in window (WFO checkin_start is 08:00, checkin_end is 08:15)
        Carbon::setTestNow(Carbon::parse('2026-06-10 08:05:00'));

        // Location of office: -6.200000, 106.816666. Let's send coordinates very close to it.
        $response = $this->actingAs($this->employeeUser)->post(route('attendance.checkin'), [
            'latitude' => -6.200100, // Very close
            'longitude' => 106.816700,
        ]);

        $response->assertRedirect(route('attendance.index'));
        $response->assertSessionHas('success', 'Checked in successfully.');

        $this->assertDatabaseHas('attendances', [
            'user_id' => $this->employeeUser->id,
            'date' => '2026-06-10',
            'checkin_status' => 'ontime',
        ]);
    }

    /**
     * Failed check-in for WFO contract outside coordinates.
     */
    public function test_wfo_checkin_failed_outside_radius(): void
    {
        $this->employeeUser->update(['contract_id' => $this->wfoContract->id]);

        Carbon::setTestNow(Carbon::parse('2026-06-10 08:05:00'));

        // Location far away (e.g. Bandung)
        $response = $this->actingAs($this->employeeUser)->post(route('attendance.checkin'), [
            'latitude' => -6.917464,
            'longitude' => 107.619122,
        ]);

        $response->assertRedirect(route('attendance.index'));
        $response->assertSessionHas('error');
        $this->assertStringContainsString('outside the allowed office radius', session('error'));

        $this->assertDatabaseMissing('attendances', [
            'user_id' => $this->employeeUser->id,
            'date' => '2026-06-10',
        ]);
    }

    /**
     * Successful check-in for WFH/WFA contracts bypassing coordinates.
     */
    public function test_wfh_wfa_checkin_bypasses_radius_check(): void
    {
        // 1. WFH
        $this->employeeUser->update(['contract_id' => $this->wfhContract->id]);

        Carbon::setTestNow(Carbon::parse('2026-06-10 08:30:00')); // Within WFH check-in window (08:00 - 09:00)

        // Location far away
        $response = $this->actingAs($this->employeeUser)->post(route('attendance.checkin'), [
            'latitude' => -6.917464,
            'longitude' => 107.619122,
        ]);

        $response->assertRedirect(route('attendance.index'));
        $response->assertSessionHas('success', 'Checked in successfully.');

        $this->assertDatabaseHas('attendances', [
            'user_id' => $this->employeeUser->id,
            'date' => '2026-06-10',
            'checkin_status' => 'ontime',
        ]);

        // Clean up attendance record for next assertion
        Attendance::query()->delete();

        // 2. WFA
        $this->employeeUser->update(['contract_id' => $this->wfaContract->id]);

        Carbon::setTestNow(Carbon::parse('2026-06-10 08:30:00')); // Within WFA check-in window (07:00 - 10:00)

        // Location far away
        $response = $this->actingAs($this->employeeUser)->post(route('attendance.checkin'), [
            'latitude' => -7.250445,
            'longitude' => 112.768845,
        ]);

        $response->assertRedirect(route('attendance.index'));
        $response->assertSessionHas('success', 'Checked in successfully.');

        $this->assertDatabaseHas('attendances', [
            'user_id' => $this->employeeUser->id,
            'date' => '2026-06-10',
            'checkin_status' => 'ontime',
        ]);
    }

    /**
     * Lateness determination logic based on contract time definitions.
     */
    public function test_checkin_lateness_determination(): void
    {
        $this->employeeUser->update(['contract_id' => $this->wfoContract->id]);

        // WFO checkin_end is 08:15:00. Let's travel to 08:16:00.
        Carbon::setTestNow(Carbon::parse('2026-06-10 08:16:00'));

        $response = $this->actingAs($this->employeeUser)->post(route('attendance.checkin'), [
            'latitude' => -6.200000,
            'longitude' => 106.816666,
        ]);

        $response->assertRedirect(route('attendance.index'));
        $response->assertSessionHas('success', 'Checked in successfully.');

        $this->assertDatabaseHas('attendances', [
            'user_id' => $this->employeeUser->id,
            'date' => '2026-06-10',
            'checkin_status' => 'late',
        ]);
    }

    /**
     * Cannot check in twice on the same day.
     */
    public function test_cannot_checkin_twice(): void
    {
        $this->employeeUser->update(['contract_id' => $this->wfoContract->id]);

        Carbon::setTestNow(Carbon::parse('2026-06-10 08:05:00'));

        // First check-in
        $this->actingAs($this->employeeUser)->post(route('attendance.checkin'), [
            'latitude' => -6.200000,
            'longitude' => 106.816666,
        ]);

        // Second check-in
        $response = $this->actingAs($this->employeeUser)->post(route('attendance.checkin'), [
            'latitude' => -6.200000,
            'longitude' => 106.816666,
        ]);

        $response->assertRedirect(route('attendance.index'));
        $response->assertSessionHas('error', 'You have already checked in today.');
    }

    /**
     * Checkout validation requiring early_leaving_reason if before shift end time.
     */
    public function test_checkout_early_requires_reason(): void
    {
        $this->employeeUser->update(['contract_id' => $this->wfoContract->id]);

        Carbon::setTestNow(Carbon::parse('2026-06-10 08:05:00'));

        // Check in first
        $this->actingAs($this->employeeUser)->post(route('attendance.checkin'), [
            'latitude' => -6.200000,
            'longitude' => 106.816666,
        ]);

        // Travel to 15:00 (before checkout_time 17:00:00)
        Carbon::setTestNow(Carbon::parse('2026-06-10 15:00:00'));

        // Attempt checkout without early reason
        $response = $this->actingAs($this->employeeUser)->post(route('attendance.checkout'), [
            'latitude' => -6.200000,
            'longitude' => 106.816666,
            'early_leaving_reason' => '',
        ]);

        $response->assertRedirect(route('attendance.index'));
        $response->assertSessionHas('error', 'Reason for early checkout is required.');

        // Verify checkout time is not set in database
        $this->assertDatabaseHas('attendances', [
            'user_id' => $this->employeeUser->id,
            'date' => '2026-06-10',
            'checkout_time' => null,
        ]);

        // Attempt checkout with early reason
        $response = $this->actingAs($this->employeeUser)->post(route('attendance.checkout'), [
            'latitude' => -6.200000,
            'longitude' => 106.816666,
            'early_leaving_reason' => 'Feeling sick, going to the doctor.',
        ]);

        $response->assertRedirect(route('attendance.index'));
        $response->assertSessionHas('success', 'Checked out successfully.');

        $this->assertDatabaseHas('attendances', [
            'user_id' => $this->employeeUser->id,
            'date' => '2026-06-10',
            'checkout_status' => 'early_leaving',
            'early_leaving_reason' => 'Feeling sick, going to the doctor.',
        ]);
    }

    /**
     * Normal checkout: checking out at or after checkout_time does not require early_leaving_reason.
     */
    public function test_normal_checkout_success(): void
    {
        $this->employeeUser->update(['contract_id' => $this->wfoContract->id]);

        Carbon::setTestNow(Carbon::parse('2026-06-10 08:05:00'));

        // Check in first
        $this->actingAs($this->employeeUser)->post(route('attendance.checkin'), [
            'latitude' => -6.200000,
            'longitude' => 106.816666,
        ]);

        // Travel to 17:05 (after checkout_time 17:00:00)
        Carbon::setTestNow(Carbon::parse('2026-06-10 17:05:00'));

        // Checkout without early reason (should succeed normally)
        $response = $this->actingAs($this->employeeUser)->post(route('attendance.checkout'), [
            'latitude' => -6.200000,
            'longitude' => 106.816666,
        ]);

        $response->assertRedirect(route('attendance.index'));
        $response->assertSessionHas('success', 'Checked out successfully.');

        $this->assertDatabaseHas('attendances', [
            'user_id' => $this->employeeUser->id,
            'date' => '2026-06-10',
            'checkout_status' => 'normal',
            'early_leaving_reason' => null,
        ]);
    }

    /**
     * Cannot check out without checking in first.
     */
    public function test_cannot_checkout_without_checkin(): void
    {
        $this->employeeUser->update(['contract_id' => $this->wfoContract->id]);

        Carbon::setTestNow(Carbon::parse('2026-06-10 17:05:00'));

        $response = $this->actingAs($this->employeeUser)->post(route('attendance.checkout'), [
            'latitude' => -6.200000,
            'longitude' => 106.816666,
        ]);

        $response->assertRedirect(route('attendance.index'));
        $response->assertSessionHas('error', 'You must check in first before checking out.');
    }

    /**
     * WFH / WFA checkout bypasses location radius constraints.
     */
    public function test_wfh_wfa_checkout_bypasses_radius_check(): void
    {
        $this->employeeUser->update(['contract_id' => $this->wfhContract->id]);

        Carbon::setTestNow(Carbon::parse('2026-06-10 08:30:00'));

        // Check in from far away location
        $this->actingAs($this->employeeUser)->post(route('attendance.checkin'), [
            'latitude' => -6.917464,
            'longitude' => 107.619122,
        ]);

        // Travel to 17:05 (after checkout_time 17:00:00)
        Carbon::setTestNow(Carbon::parse('2026-06-10 17:05:00'));

        // Checkout from another far away location
        $response = $this->actingAs($this->employeeUser)->post(route('attendance.checkout'), [
            'latitude' => -7.250445,
            'longitude' => 112.768845,
        ]);

        $response->assertRedirect(route('attendance.index'));
        $response->assertSessionHas('success', 'Checked out successfully.');

        $this->assertDatabaseHas('attendances', [
            'user_id' => $this->employeeUser->id,
            'date' => '2026-06-10',
            'checkout_status' => 'normal',
            'checkout_latitude' => -7.250445,
            'checkout_longitude' => 112.768845,
        ]);
    }
}
