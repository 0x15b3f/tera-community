<?php

namespace Database\Seeders;

use App\Models\AboutItem;
use App\Models\Stat;
use Illuminate\Database\Seeder;

class AboutSeeder extends Seeder
{
    public function run(): void
    {
        $timeline = [
            ['البدايات', 'نشأة القرية وأسماء العائلات الأولى — النص ده بيتكتب من لوحة التحكم، ومعاه صور قديمة لو حبيت.', 'i-landmark', 't-amber'],
            ['أول مدرسة', 'تاريخ افتتاح أول مدرسة بالقرية وأشهر خريجيها.', 'i-school', 't-teal'],
            ['توصيل الكهرباء والمياه', 'سنة دخول المرافق الأساسية للقرية وتطور العمران.', 'i-wrench', 't-blue'],
            ['تيره النهارده', 'صورة حديثة للقرية: الشوارع الرئيسية، المساجد، والوحدة الصحية.', 'i-pin', 't-green'],
        ];

        foreach ($timeline as $i => [$title, $body, $icon, $theme]) {
            AboutItem::updateOrCreate(
                ['type' => 'timeline', 'title' => $title],
                ['body' => $body, 'icon' => $icon, 'theme' => $theme, 'sort_order' => $i + 1, 'is_active' => true]
            );
        }

        $achievements = [
            ['أبناؤنا المتفوقين', 'أوائل الشهادات والجامعات من أبناء تيره — قائمة تتحدث كل سنة.', 'i-star', 't-amber'],
            ['مشروعات خدمية', 'رصف الطريق الرئيسي وتجديد الوحدة الصحية بجهود الأهالي.', 'i-news', 't-green'],
            ['قوافل خيرية', 'قوافل طبية وكسوة بتنظمها جمعيات القرية بشكل دوري.', 'i-users', 't-blue'],
        ];

        foreach ($achievements as $i => [$title, $body, $icon, $theme]) {
            AboutItem::updateOrCreate(
                ['type' => 'achievement', 'title' => $title],
                ['body' => $body, 'icon' => $icon, 'theme' => $theme, 'sort_order' => $i + 1, 'is_active' => true]
            );
        }

        $stats = [['+١٥ ألف', 'نسمة'], ['+١٢٠', 'خدمة مسجلة'], ['١٨٨٧', 'أقدم وثيقة']];

        foreach ($stats as $i => [$value, $label]) {
            Stat::updateOrCreate(
                ['label' => $label],
                ['value' => $value, 'sort_order' => $i + 1, 'is_active' => true]
            );
        }
    }
}
