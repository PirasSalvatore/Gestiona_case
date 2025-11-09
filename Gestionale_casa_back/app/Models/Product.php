<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public function commonExpenses()
    {
        return $this->belongsToMany(CommonExpense::class)->withPivot(['quantity']);
    }
}
