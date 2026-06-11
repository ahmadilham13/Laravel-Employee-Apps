<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contract extends Model
{
    use HasFactory;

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
}
