<?php

namespace App\Models;

use Illuminate\Support\Str;

trait HasSlug
{
    /**
     * Arabic-friendly slug: keeps Arabic letters when Str::slug() strips them.
     */
    public static function makeSlug(string $name): string
    {
        $slug = Str::slug($name);

        if ($slug === '') {
            $slug = preg_replace('/[^\p{L}\p{N}]+/u', '-', $name) ?? '';
            $slug = trim($slug, '-');
        }

        return $slug !== '' ? mb_strtolower($slug) : 'item';
    }

    public static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = static::makeSlug($name);
        $slug = $base;
        $i = 2;

        while (static::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    /**
     * Text the slug is built from. Models can override it (e.g. to drop titles).
     */
    protected function slugSource(): string
    {
        return (string) $this->name;
    }

    protected static function bootHasSlug(): void
    {
        static::saving(function (self $model) {
            if (blank($model->slug) || ($model->isDirty('name') && ! $model->isDirty('slug'))) {
                $model->slug = static::uniqueSlug($model->slugSource(), $model->getKey());
            }
        });
    }
}
