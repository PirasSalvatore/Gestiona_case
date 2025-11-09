<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommonExpense extends Model
{
    protected $fillable = [
        'user',
        'purchase_date',
        'amount',
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class)
            ->withPivot('quantity')
            ->withTimestamps();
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
