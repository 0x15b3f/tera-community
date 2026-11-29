<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = ['name', 'phone', 'type', 'body', 'status'];

    public const TYPES = [
        'ad' => 'إضافة إعلان',
        'info' => 'معلومة عن القرية',
        'martyr' => 'اسم شهيد',
        'contact' => 'استفسار',
    ];

    public const STATUSES = [
        'new' => 'جديد',
        'read' => 'تمت القراءة',
        'done' => 'تم',
    ];

    public function scopeNew(Builder $query): Builder
    {
        return $query->where('status', 'new');
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? 'استفسار';
    }
}
