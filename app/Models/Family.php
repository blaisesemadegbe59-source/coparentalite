<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Child;

class Family extends Model
{
    protected $fillable = [
        'name',
        'status',
        'children_count'
    ];

    public function children()
    {
        return $this->hasMany(Child::class);
    }

    public function expenses()
{
    return $this->hasMany(Expense::class);
}
}
