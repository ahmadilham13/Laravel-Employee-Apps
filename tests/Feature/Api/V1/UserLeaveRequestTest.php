<?php

namespace Tests\Feature\Api\V1;

use App\Models\LeaveRequest;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserLeaveRequestTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        
        $permission = \Spatie\Permission\Models\Permission::firstOrCreate(['name' => 'request-leaves']);
        $this->user->givePermissionTo($permission);
    }

    public function test_user_can_get_their_leave_requests()
    {
        LeaveRequest::factory()->count(3)->create([
            'user_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user, 'sanctum')->getJson('/api/v1/leave-requests');

        $response->assertStatus(200)
            ->assertJsonCount(3, 'data')
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'start_date',
                        'end_date',
                        'reason',
                        'status',
                        'duration',
                    ],
                ],
                'meta',
                'links',
            ]);
    }

    public function test_user_can_submit_leave_request()
    {
        $startDate = Carbon::now()->addDays(2)->format('Y-m-d');
        $endDate = Carbon::now()->addDays(4)->format('Y-m-d');

        $response = $this->actingAs($this->user, 'sanctum')->postJson('/api/v1/leave-requests', [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'reason' => 'Liburan keluarga',
        ]);

        $response->assertStatus(201)
            ->assertJsonFragment([
                'start_date' => $startDate,
                'end_date' => $endDate,
                'reason' => 'Liburan keluarga',
                'status' => 'pending',
                'duration' => 3,
            ]);

        $this->assertDatabaseHas('leave_requests', [
            'user_id' => $this->user->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'reason' => 'Liburan keluarga',
            'status' => 'pending',
        ]);
    }

    public function test_user_cannot_submit_overlapping_leave_request()
    {
        $startDate = Carbon::now()->addDays(2)->format('Y-m-d');
        $endDate = Carbon::now()->addDays(4)->format('Y-m-d');

        LeaveRequest::factory()->create([
            'user_id' => $this->user->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->user, 'sanctum')->postJson('/api/v1/leave-requests', [
            'start_date' => Carbon::now()->addDays(3)->format('Y-m-d'),
            'end_date' => Carbon::now()->addDays(5)->format('Y-m-d'),
            'reason' => 'Acara lain',
        ]);

        $response->assertStatus(422)
            ->assertJsonFragment([
                'message' => 'Anda sudah memiliki pengajuan cuti (pending/approved) pada tanggal tersebut.',
            ]);
    }

    public function test_user_can_cancel_pending_leave_request()
    {
        $leaveRequest = LeaveRequest::factory()->create([
            'user_id' => $this->user->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->user, 'sanctum')->postJson("/api/v1/leave-requests/{$leaveRequest->id}/cancel");

        $response->assertStatus(200)
            ->assertJsonFragment([
                'message' => 'Pengajuan cuti berhasil dibatalkan.',
            ]);

        $this->assertDatabaseMissing('leave_requests', [
            'id' => $leaveRequest->id,
        ]);
    }

    public function test_user_cannot_cancel_approved_leave_request()
    {
        $leaveRequest = LeaveRequest::factory()->create([
            'user_id' => $this->user->id,
            'status' => 'approved',
        ]);

        $response = $this->actingAs($this->user, 'sanctum')->postJson("/api/v1/leave-requests/{$leaveRequest->id}/cancel");

        $response->assertStatus(403)
            ->assertJsonFragment([
                'message' => 'Hanya pengajuan berstatus pending yang dapat dibatalkan.',
            ]);

        $this->assertDatabaseHas('leave_requests', [
            'id' => $leaveRequest->id,
        ]);
    }

    public function test_user_cannot_cancel_other_users_leave_request()
    {
        $otherUser = User::factory()->create();
        $leaveRequest = LeaveRequest::factory()->create([
            'user_id' => $otherUser->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->user, 'sanctum')->postJson("/api/v1/leave-requests/{$leaveRequest->id}/cancel");

        $response->assertStatus(403)
            ->assertJsonFragment([
                'message' => 'Anda tidak memiliki akses untuk membatalkan pengajuan cuti ini.',
            ]);

        $this->assertDatabaseHas('leave_requests', [
            'id' => $leaveRequest->id,
        ]);
    }
}
