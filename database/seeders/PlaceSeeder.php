<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Place;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class PlaceSeeder extends Seeder
{
    /**
     * Opening-hours presets: [opens_at, closes_at, friday_closed].
     */
    private const HOURS = [
        'shop' => ['10:00', '23:00', false],
        'early' => ['08:00', '20:00', false],
        'clinic' => ['17:00', '22:00', true],
        'always' => ['00:00', '23:59', false],
    ];

    public function run(): void
    {
        $centerLat = (float) Setting::get('site.village_lat', '30.0444000');
        $centerLng = (float) Setting::get('site.village_lng', '31.2357000');
        $places = require database_path('seeders/data/places.php');
        $categories = Category::pluck('id', 'name');

        foreach ($places as $i => $data) {
            $place = Place::updateOrCreate(
                ['name' => $data['name']],
                [
                    'category_id' => $categories[$data['category']] ?? null,
                    'tagline' => $data['tagline'],
                    'description' => $data['description'],
                    'address' => $data['address'],
                    'phone' => $data['phone'],
                    'whatsapp' => $data['whatsapp'] ?? $data['phone'],
                    'lat' => $centerLat + ($data['d_lat'] ?? 0),
                    'lng' => $centerLng + ($data['d_lng'] ?? 0),
                    'rating' => $data['rating'],
                    'reviews_count' => $data['reviews'],
                    'icon' => $data['icon'],
                    'theme' => $data['theme'],
                    'is_featured' => $data['featured'] ?? false,
                    'is_active' => true,
                    'sort_order' => $i + 1,
                ]
            );

            $place->tags()->delete();
            foreach ($data['tags'] as $order => $tag) {
                $place->tags()->create(['name' => $tag, 'sort_order' => $order]);
            }

            $place->hours()->delete();
            [$opens, $closes, $fridayClosed] = self::HOURS[$data['hours'] ?? 'shop'];
            for ($day = 0; $day <= 6; $day++) {
                $closed = $fridayClosed && $day === 5;
                $place->hours()->create([
                    'day_of_week' => $day,
                    'opens_at' => $closed ? null : $opens,
                    'closes_at' => $closed ? null : $closes,
                    'is_closed' => $closed,
                ]);
            }
        }
    }
}
