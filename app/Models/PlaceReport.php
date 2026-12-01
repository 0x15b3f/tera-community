<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlaceReport extends Model
{
    protected $fillable = ['place_id', 'reason', 'note', 'reporter_ip', 'handled_at'];

    protected $casts = ['handled_at' => 'datetime'];

    public const REASONS = [
        'wrong_phone' => 'الرقم غلط',
        'closed' => 'المكان اتقفل',
        'other' => 'حاجة تانية',
    ];

    public function place(): BelongsTo
    {
        return $this->belongsTo(Place::class);
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->whereNull('handled_at');
    }

    public function reasonLabel(): string
    {
        return self::REASONS[$this->reason] ?? 'حاجة تانية';
    }
}
