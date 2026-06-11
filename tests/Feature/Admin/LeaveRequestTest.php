<?php

namespace Tests\Feature\Admin;

use App\Models\Contract;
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
     * Unauthenticated user cannot access admin leave requests.
     */
    public function test_unauthenticated_user_cannot_access_admin_leave_requests(): void
    {
        $response = $this->get(route('admin.leave-requests.index'));
        $response->assertRedirect(route('login'));
    }

    /**
     * Employee without 'approve-leaves' permission cannot access admin leave requests.
     */
    public function test_employee_without_permission_cannot_access_admin_leave_requests(): void
    {
        $user = User::factory()->create();
        $user->assignRole('employee'); // Has only 'view-attendance' and 'request-leaves'

        $this->actingAs($user)->get(route('admin.leave-requests.index'))->assertStatus(403);
    }

    /**
     * HRD can view all leave requests.
     */
    public function test_hrd_can_view_all_leave_requests(): void
    {
        $hrd = User::factory()->create();
        $hrd->assignRole('hrd');

        LeaveRequest::factory()->count(3)->create();

        $response = $this->actingAs($hrd)->get(route('admin.leave-requests.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.leaves.index');
        $response->assertViewHas('leaveRequests');
    }

    /**
     * HRD can filter leave requests by status.
     */
    public function test_hrd_can_filter_leave_requests_by_status(): void
    {
        $hrd = User::factory()->create();
        $hrd->assignRole('hrd');

        LeaveRequest::factory()->create(['status' => 'pending']);
        LeaveRequest::factory()->create(['status' => 'approved', 'approved_by' => $hrd->id]);

        $response = $this->actingAs($hrd)->get(route('admin.leave-requests.index', ['status' => 'pending']));

        $response->assertStatus(200);
        $leaveRequests = $response->viewData('leaveRequests');
        $this->assertTrue($leaveRequests->every(fn ($lr) => $lr->status === 'pending'));
    }

    /**
     * HRD can approve a pending leave request.
     */
    public function test_hrd_can_approve_pending_leave_request(): void
    {
        $hrd = User::factory()->create();
        $hrd->assignRole('hrd');

        $employee = User::factory()->create();
        $leave = LeaveRequest::factory()->create([
            'user_id' => $employee->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($hrd)->post(route('admin.leave-requests.approve', $leave));

        $response->assertRedirect(route('admin.leave-requests.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('leave_requests', [
            'id' => $leave->id,
            'status' => 'approved',
            'approved_by' => $hrd->id,
        ]);
    }

    /**
     * HRD can reject a pending leave request.
     */
    public function test_hrd_can_reject_pending_leave_request(): void
    {
        $hrd = User::factory()->create();
        $hrd->assignRole('hrd');

        $employee = User::factory()->create();
        $leave = LeaveRequest::factory()->create([
            'user_id' => $employee->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($hrd)->post(route('admin.leave-requests.reject', $leave));

        $response->assertRedirect(route('admin.leave-requests.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('leave_requests', [
            'id' => $leave->id,
            'status' => 'rejected',
            'approved_by' => $hrd->id,
        ]);
    }

    /**
     * HRD cannot approve an already approved leave request.
     */
    public function test_hrd_cannot_approve_already_approved_leave_request(): void
    {
        $hrd = User::factory()->create();
        $hrd->assignRole('hrd');

        $leave = LeaveRequest::factory()->create([
            'status' => 'approved',
            'approved_by' => $hrd->id,
        ]);

        $response = $this->actingAs($hrd)->post(route('admin.leave-requests.approve', $leave));

        $response->assertRedirect(route('admin.leave-requests.index'));
        $response->assertSessionHas('error');
    }

    /**
     * HRD cannot reject an already rejected leave request.
     */
    public function test_hrd_cannot_reject_already_rejected_leave_request(): void
    {
        $hrd = User::factory()->create();
        $hrd->assignRole('hrd');

        $leave = LeaveRequest::factory()->create([
            'status' => 'rejected',
            'approved_by' => $hrd->id,
        ]);

        $response = $this->actingAs($hrd)->post(route('admin.leave-requests.reject', $leave));

        $response->assertRedirect(route('admin.leave-requests.index'));
        $response->assertSessionHas('error');
    }

    /**
     * When a leave is approved, check-in is blocked on those dates.
     */
    public function test_checkin_is_blocked_for_user_on_approved_leave(): void
    {
        $contract = Contract::first();

        $employee = User::factory()->create(['contract_id' => $contract->id]);
        $employee->assignRole('employee');

        LeaveRequest::factory()->create([
            'user_id' => $employee->id,
            'start_date' => now()->toDateString(),
            'end_date' => now()->toDateString(),
            'status' => 'approved',
        ]);

        $response = $this->actingAs($employee)->post(route('attendance.checkin'), [
            'latitude' => -6.200000,
            'longitude' => 106.816666,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');

        $this->assertDatabaseMissing('attendances', [
            'user_id' => $employee->id,
            'date' => now()->toDateString(),
        ]);
    }
}
