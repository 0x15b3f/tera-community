<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Offer extends Model
{
    protected $fillable = [
        'place_id', 'title', 'description', 'badge', 'cta_label', 'theme',
        'starts_at', 'ends_at', 'is_featured', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'starts_at' => 'date',
        'ends_at' => 'date',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function place(): BelongsTo
    {
        return $this->belongsTo(Place::class);
    }

    public function scopeLive(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where(fn (Builder $q) => $q->whereNull('starts_at')->orWhereDate('starts_at', '<=', now()))
            ->where(fn (Builder $q) => $q->whereNull('ends_at')->orWhereDate('ends_at', '>=', now()));
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderByDesc('is_featured')->orderBy('sort_order')->orderByDesc('id');
    }

    public function endsLabel(): string
    {
        if (! $this->ends_at) {
            return 'مستمر';
        }

        $days = (int) now()->startOfDay()->diffInDays($this->ends_at->startOfDay(), false);

        if ($days < 0) {
            return 'انتهى';
        }

        if ($days === 0) {
            return 'آخر يوم';
        }

        if ($days === 1) {
            return 'لسه يوم';
        }

        if ($days <= 10) {
            return 'لسه '.ar_num($days).' أيام';
        }

        return 'حتى '.ar_num($this->ends_at->format('j')).' '.$this->monthName();
    }

    public function monthName(): string
    {
        $months = ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'];

        return $months[(int) $this->ends_at->format('n') - 1] ?? '';
    }
}
