<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeEnvironment extends Model
{
    public function cleaningShift()
    {
        return $this->hasOne(CleaningShift::class);
    }

    public function homes()
    {
        return $this->belongsToMany(Home::class);
    }
}
