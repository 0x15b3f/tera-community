<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['مطاعم', 'restaurants', 'i-fork', 't-green', 'أكل بلدي ومشويات ووجبات سريعة'],
            ['كافيهات', 'cafes', 'i-cup', 't-brown', 'قهوة ومشروبات ومكان للقعدة'],
            ['عيادات', 'clinics', 'i-steth', 't-blue', 'عيادات خاصة ومراكز طبية'],
            ['صيدليات', 'pharmacies', 'i-pharma', 't-red', 'صيدليات ومناوبات'],
            ['مدرسين', 'teachers', 'i-cap', 't-purple', 'دروس خصوصية ومجموعات'],
            ['سناتر', 'centers', 'i-school', 't-teal', 'سناتر دروس ومراجعات'],
            ['سوبر ماركت', 'supermarkets', 'i-cart', 't-amber', 'بقالة وسوبر ماركت'],
            ['جزارة', 'butchers', 'i-meat', 't-pink', 'لحوم بلدي ودواجن'],
            ['مواصلات', 'transport', 'i-bus', 't-gray', 'ميكروباص وتوكتوك وأرقام السواقين'],
            ['حرفيين', 'crafts', 'i-wrench', 't-brown', 'كهربا وسباكة ونجارة وحدادة'],
            ['خدمات إلكترونية', 'eservices', 'i-wifi', 't-blue', 'فوري ومحافظ وإنترنت وخدمات حكومية'],
            ['موبايلات', 'mobile', 'i-mobile', 't-gray', 'بيع وصيانة واكسسوارات'],
            ['عطارة', 'attara', 'i-leaf', 't-green', 'أعشاب وبهارات وزيوت وعسل'],
            ['إعلانات وسوشيال', 'ads', 'i-mega', 't-amber', 'إدارة صفحات وإعلانات وتصميم'],
        ];

        foreach ($categories as $i => [$name, $slug, $icon, $theme, $tagline]) {
            Category::updateOrCreate(
                ['name' => $name],
                [
                    'slug' => $slug,
                    'icon' => $icon,
                    'theme' => $theme,
                    'tagline' => $tagline,
                    'sort_order' => $i + 1,
                    'is_active' => true,
                ]
            );
        }
    }
}
