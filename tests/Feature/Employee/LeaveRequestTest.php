<?php

namespace Tests\Feature\Employee;

use App\Models\LeaveRequest;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeaveRequestTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleAndPermissionSeeder::class);
    }

    /**
     * Unauthenticated user cannot access leave requests.
     */
    public function test_unauthenticated_user_cannot_access_leave_requests(): void
    {
        $response = $this->get(route('leave-requests.index'));
        $response->assertRedirect(route('login'));
    }

    /**
     * User without 'request-leaves' permission cannot access leave requests.
     */
    public function test_user_without_permission_cannot_access_leave_requests(): void
    {
        $user = User::factory()->create();
        // Do not assign 'employee' role which has the permission

        $this->actingAs($user)->get(route('leave-requests.index'))->assertStatus(403);
    }

    /**
     * Employee can view their own leave requests.
     */
    public function test_employee_can_view_leave_requests_index(): void
    {
        $user = User::factory()->create();
        $user->assignRole('employee');

        LeaveRequest::factory()->count(3)->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->get(route('leave-requests.index'));

        $response->assertStatus(200);
        $response->assertViewIs('employee.leaves.index');
        $response->assertViewHas('leaveRequests');
    }

    /**
     * Employee can view the create leave request form.
     */
    public function test_employee_can_view_create_leave_request_form(): void
    {
        $user = User::factory()->create();
        $user->assignRole('employee');

        $response = $this->actingAs($user)->get(route('leave-requests.create'));

        $response->assertStatus(200);
        $response->assertViewIs('employee.leaves.create');
    }

    /**
     * Employee can submit a valid leave request.
     */
    public function test_employee_can_submit_leave_request(): void
    {
        $user = User::factory()->create();
        $user->assignRole('employee');

        $startDate = now()->addDays(2)->toDateString();
        $endDate = now()->addDays(4)->toDateString();

        $response = $this->actingAs($user)->post(route('leave-requests.store'), [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'reason' => 'Acara keluarga di luar kota',
        ]);

        $response->assertRedirect(route('leave-requests.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('leave_requests', [
            'user_id' => $user->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => 'pending',
        ]);
    }

    /**
     * Leave request validation fails if end date is before start date.
     */
    public function test_leave_request_fails_when_end_date_before_start_date(): void
    {
        $user = User::factory()->create();
        $user->assignRole('employee');

        $startDate = now()->addDays(5)->toDateString();
        $endDate = now()->addDays(2)->toDateString();

        $response = $this->actingAs($user)->post(route('leave-requests.store'), [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'reason' => 'Liburan',
        ]);

        $response->assertSessionHasErrors('end_date');
        $this->assertDatabaseMissing('leave_requests', ['user_id' => $user->id]);
    }

    /**
     * Leave request validation fails if reason is too short.
     */
    public function test_leave_request_fails_when_reason_too_short(): void
    {
        $user = User::factory()->create();
        $user->assignRole('employee');

        $response = $this->actingAs($user)->post(route('leave-requests.store'), [
            'start_date' => now()->addDays(2)->toDateString(),
            'end_date' => now()->addDays(3)->toDateString(),
            'reason' => 'Sakit', // Less than 10 chars
        ]);

        $response->assertSessionHasErrors('reason');
        $this->assertDatabaseMissing('leave_requests', ['user_id' => $user->id]);
    }

    /**
     * Employee cannot submit a leave request that overlaps with an existing one.
     */
    public function test_employee_cannot_submit_overlapping_leave_request(): void
    {
        $user = User::factory()->create();
        $user->assignRole('employee');

        // Existing leave
        LeaveRequest::factory()->create([
            'user_id' => $user->id,
            'start_date' => now()->addDays(5)->toDateString(),
            'end_date' => now()->addDays(10)->toDateString(),
            'status' => 'pending',
        ]);

        // Attempting to request overlapping leave
        $response = $this->actingAs($user)->post(route('leave-requests.store'), [
            'start_date' => now()->addDays(8)->toDateString(),
            'end_date' => now()->addDays(12)->toDateString(),
            'reason' => 'Cuti tambahan',
        ]);

        $response->assertRedirect(route('leave-requests.create'));
        $response->assertSessionHas('error');
    }

    /**
     * Employee can cancel their own pending leave request.
     */
    public function test_employee_can_cancel_own_pending_leave_request(): void
    {
        $user = User::factory()->create();
        $user->assignRole('employee');

        $leave = LeaveRequest::factory()->create([
            'user_id' => $user->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($user)->delete(route('leave-requests.destroy', $leave));

        $response->assertRedirect(route('leave-requests.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('leave_requests', ['id' => $leave->id]);
    }

    /**
     * Employee cannot cancel another user's leave request.
     */
    public function test_employee_cannot_cancel_another_users_leave_request(): void
    {
        $user1 = User::factory()->create();
        $user1->assignRole('employee');

        $user2 = User::factory()->create();
        $user2->assignRole('employee');

        $leave = LeaveRequest::factory()->create([
            'user_id' => $user2->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($user1)->delete(route('leave-requests.destroy', $leave));

        // Returns 403 Forbidden via authorize or abort_if
        $response->assertStatus(403);
        $this->assertDatabaseHas('leave_requests', ['id' => $leave->id]);
    }

    /**
     * Employee cannot cancel an approved or rejected leave request.
     */
    public function test_employee_cannot_cancel_approved_leave_request(): void
    {
        $user = User::factory()->create();
        $user->assignRole('employee');

        $leave = LeaveRequest::factory()->create([
            'user_id' => $user->id,
            'status' => 'approved',
            'approved_by' => User::factory()->create()->id,
        ]);

        $response = $this->actingAs($user)->delete(route('leave-requests.destroy', $leave));

        $response->assertRedirect(route('leave-requests.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('leave_requests', ['id' => $leave->id]);
    }
}
