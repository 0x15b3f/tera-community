<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TeacherSlot extends Model
{
    protected $fillable = ['teacher_id', 'day_of_week', 'time_label'];

    protected $casts = ['day_of_week' => 'integer'];

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }
}
