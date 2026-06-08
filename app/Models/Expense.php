<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $fillable = [

        'title',
        'amount',
        'category',
        'paid_by',
        'status',

        'family_id',
        'child_id'

    ];

    public function family()
    {
        return $this->belongsTo(Family::class);
    }

    public function child()
    {
        return $this->belongsTo(Child::class);
    }
}