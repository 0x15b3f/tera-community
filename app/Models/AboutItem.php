<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class AboutItem extends Model
{
    protected $fillable = ['type', 'title', 'body', 'icon', 'theme', 'sort_order', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public const TYPES = [
        'timeline' => 'تاريخ القرية',
        'achievement' => 'إنجاز',
    ];

    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type)->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }
}
