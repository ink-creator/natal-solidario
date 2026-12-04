<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassAccess extends Model
{
    protected $fillable = [
        'class_name',
        'institutional_email',
        'password',
        'status',
        'approved_at',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'approved_at' => 'datetime',
        ];
    }
}
