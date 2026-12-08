<?php

namespace App\Observers;

use App\Services\Mirror;
use Illuminate\Database\Eloquent\Model;

/**
 * Any change to the directory data schedules one mirror push per request.
 */
class MirrorObserver
{
    public function saved(Model $model): void
    {
        Mirror::pushLater();
    }

    public function deleted(Model $model): void
    {
        Mirror::pushLater();
    }
}
