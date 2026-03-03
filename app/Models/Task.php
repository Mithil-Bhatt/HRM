<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{

    protected $fillable = [
    'user_id',
    'assigned_by',
    'title',
    'description',
    'due_date',
    'status',
    'completed_at',
    'priority',
];

protected $dates = [
        'due_date',
        'completed_at', 
    ];

        protected $casts = [
        'due_date' => 'datetime',
        'completed_at' => 'datetime',
    ];


public function user()
    {
        return $this->belongsTo(User::class);
    }


      public function employee()
    {
        return $this->belongsTo(User::class, 'user_id');
    }


   
   public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function projects()
{
    return $this->belongsToMany(Project::class);
}


}
