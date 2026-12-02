<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DriverOrder extends Model
{
    protected $fillable = [
        'driver_id', 'place_id', 'place_name', 'items', 'customer_name',
        'customer_phone', 'note', 'status', 'requester_ip',
    ];

    public const STATUSES = [
        'new' => 'جديد',
        'done' => 'اتنفذ',
        'cancelled' => 'ملغي',
    ];

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    public function place(): BelongsTo
    {
        return $this->belongsTo(Place::class);
    }

    public function scopeNew(Builder $query): Builder
    {
        return $query->where('status', 'new');
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? 'جديد';
    }

    /**
     * The message the driver gets on WhatsApp. Plain text on purpose: it is
     * the customer's own order, sent from the customer's phone.
     */
    public function waText(): string
    {
        $lines = ['أوردر جديد من تيره', 'المكان: '.($this->place_name ?: 'غير محدد'), 'الطلب: '.$this->items];

        if (filled($this->customer_name)) {
            $lines[] = 'الاسم: '.$this->customer_name;
        }

        $lines[] = 'الموبايل: '.$this->customer_phone;

        if (filled($this->note)) {
            $lines[] = 'ملاحظة: '.$this->note;
        }

        $lines[] = '— من موقع تيره';

        return implode("\n", $lines);
    }
}
