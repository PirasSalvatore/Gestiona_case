<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CleaningShift extends Model
{
    protected $casts = [
        'home_environment_id' => 'integer',
        'user_id' => 'integer',
        'home_id' => 'integer',
        'date_execution' => 'datetime',
        'deadline' => 'datetime',
    ];

    public function homeEnvironment()
    {
        return $this->belongsTo(HomeEnvironment::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function home()
    {
        return $this->belongsTo(Home::class);
    }
}
