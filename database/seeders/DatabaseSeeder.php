<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SettingsSeeder::class,
            AdminUserSeeder::class,
            CategorySeeder::class,
            PlaceSeeder::class,
            TeacherSeeder::class,
            OfferSeeder::class,
            PostSeeder::class,
            AboutSeeder::class,
            DriverSeeder::class,
        ]);
    }
}
