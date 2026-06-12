<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Contract extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'name',
        'work_type',
        'checkin_start',
        'checkin_end',
        'checkout_time',
        'working_hours_per_day',
        'break_start',
        'break_end',
    ];

    /**
     * Get the users associated with this contract.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get the options for the activity log.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'work_type', 'checkin_start', 'checkin_end', 'checkout_time', 'working_hours_per_day', 'break_start', 'break_end'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
