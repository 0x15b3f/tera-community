<?php

namespace App\Livewire\Admin\Concerns;

/**
 * Every admin component needs this.
 *
 * The /admin routes sit behind the auth and admin middleware, but Livewire
 * updates arrive on a separate endpoint (/livewire/update) that no route
 * middleware covers. Without this guard any visitor could call an admin
 * component straight through that endpoint.
 */
trait RequiresAdmin
{
    public function bootRequiresAdmin(): void
    {
        $user = auth()->user();

        abort_unless($user && $user->is_admin, 403);
    }
}
