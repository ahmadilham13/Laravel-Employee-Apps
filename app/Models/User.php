<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

#[Fillable(['name', 'email', 'password', 'contract_id', 'status', 'verification_sent_count'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, HasRoles, Notifiable, LogsActivity;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the contract associated with the user.
     */
    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class);
    }

    /**
     * Send the email verification notification.
     * We override this to catch exceptions so the app doesn't crash 
     * if the mailer configuration is invalid.
     */
    public function sendEmailVerificationNotification()
    {
        try {
            $this->notify(new \Illuminate\Auth\Notifications\VerifyEmail);
        } catch (\Throwable $e) {
            // Log the error natively to Laravel logs
            \Illuminate\Support\Facades\Log::error('Failed to send verification email to ' . $this->email . ': ' . $e->getMessage());
            
            // Mark the activity log as failed
            $pendingLog = \Spatie\Activitylog\Models\Activity::where('log_name', 'email')
                ->where('properties->status', 'sending')
                ->latest()
                ->first();

            if ($pendingLog) {
                $props = $pendingLog->properties->toArray();
                $props['status'] = 'failed';
                $props['error'] = $e->getMessage();
                
                $pendingLog->update([
                    'description' => 'Failed to send email: ' . ($props['subject'] ?? 'Unknown'),
                    'properties' => $props,
                ]);
            }
        }
    }

    /**
     * Get the attendance records for the user.
     */
    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Get the leave requests for the user.
     */
    public function leaveRequests(): HasMany
    {
        return $this->hasMany(LeaveRequest::class);
    }

    /**
     * Get the options for the activity log.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'email', 'contract_id', 'status'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
