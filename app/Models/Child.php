<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Family;

class Child extends Model
{
    protected $fillable = [
        'family_id',
        'name',
        'age'
    ];

    public function family()
    {
        return $this->belongsTo(Family::class);
    }

    public function expenses()
{
    return $this->hasMany(Expense::class);
}
}
