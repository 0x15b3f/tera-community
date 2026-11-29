<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'title', 'author', 'kind', 'body', 'source', 'likes', 'comments_count',
        'image_path', 'is_published', 'published_at',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'likes' => 'integer',
        'comments_count' => 'integer',
    ];

    public const KINDS = [
        'news' => 'خبر',
        'lost' => 'مفقودات',
        'job' => 'وظيفة',
        'facebook' => 'من فيسبوك',
    ];

    public function kindLabel(): string
    {
        return self::KINDS[$this->kind] ?? 'خبر';
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderByDesc('published_at');
    }

    public function ago(): string
    {
        return $this->published_at?->locale('ar')->diffForHumans() ?? '';
    }
}
