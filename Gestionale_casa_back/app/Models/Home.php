<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Home extends Model
{
    protected $fillable = [
        'name',
        'address',
        'number_of_occupants',
        'owner_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function tenants()
    {
        return $this->belongsToMany(User::class, 'home_tenant');
    }

    public function consumers()
    {
        return $this->hasMany(Consumer::class);
    }

    public function commonExpenses()
    {
        return $this->hasMany(CommonExpense::class);
    }

    public function cleaningShifts()
    {
        return $this->hasMany(CleaningShift::class);
    }

    public function homeEnvironments()
    {
        return $this->belongsToMany(HomeEnvironment::class);
    }
}
