<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassGoalContribution extends Model
{
    protected $fillable = [
        'class_access_id',
        'goal_id',
        'quantity',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:3',
        ];
    }
}
