<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Attendance extends Model
{
    use HasFactory;

    // Fields that can be mass assigned
    protected $fillable = [
        'user_id',
        'clock_in',
        'clock_out',
        'late_comer',
        'early_leave',
        'total_hours',
        'urgent_leave_reason',
    ];

    // Make dates automatically casted to Carbon instances
    protected $dates = ['clock_in', 'clock_out', 'created_at', 'updated_at'];

       protected $casts = [
        'clock_in' => 'datetime',
        'clock_out' => 'datetime',
    ];

    // Optional: convenience methods
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
