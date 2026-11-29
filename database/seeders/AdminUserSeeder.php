<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@tera.local');

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => env('ADMIN_NAME', 'إسماعيل'),
                'password' => env('ADMIN_PASSWORD', 'tera-admin'),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
