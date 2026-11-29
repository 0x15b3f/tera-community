<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Photo extends Model
{
    protected $fillable = ['path', 'caption', 'sort_order'];

    public function photoable(): MorphTo
    {
        return $this->morphTo();
    }

    public function url(): string
    {
        return str_starts_with($this->path, 'http')
            ? $this->path
            : asset('storage/'.ltrim($this->path, '/'));
    }
}
