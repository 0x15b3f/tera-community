<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@tera.local');
        $password = (string) env('ADMIN_PASSWORD', '');

        $user = User::firstOrNew(['email' => $email]);

        // No built-in default password: a brand new admin gets a random one,
        // printed once. An existing admin keeps his password unless
        // ADMIN_PASSWORD is set on purpose, so re-seeding cannot lock him out.
        if (! $user->exists && $password === '') {
            $password = Str::password(20, symbols: false);
            $this->command?->warn('ADMIN_PASSWORD مش متحدد. الباسورد العشوائي: '.$password);
        }

        $user->fill(['name' => env('ADMIN_NAME', 'إسماعيل')]);

        if ($password !== '') {
            $user->password = $password;
        }

        $user->forceFill(['is_admin' => true, 'email_verified_at' => now()])->save();
    }
}
