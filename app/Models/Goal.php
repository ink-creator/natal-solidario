<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Goal extends Model
{
    protected $fillable = [
        'parent_id',
        'name',
        'unit',
        'target_quantity',
        'minimum_quantity',
        'maximum_quantity',
    ];

    protected function casts(): array
    {
        return [
            'target_quantity' => 'decimal:3',
            'minimum_quantity' => 'decimal:3',
            'maximum_quantity' => 'decimal:3',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('name');
    }
}
