<?php

namespace Database\Seeders;

use App\Models\Offer;
use App\Models\Place;
use Illuminate\Database\Seeder;

class OfferSeeder extends Seeder
{
    public function run(): void
    {
        $offers = [
            [
                'place' => 'مطعم البركة', 'title' => 'مطعم البركة — على الفراخ المشوية',
                'badge' => 'خصم ٢٠٪', 'theme' => '',
                'description' => 'العرض ساري على الوجبات العائلية طوال الأسبوع. اذكر إنك جاي من دليل تيره.',
                'cta' => 'اتصل دلوقتي', 'ends_in' => 14, 'featured' => true,
            ],
            [
                'place' => 'سوبر ماركت التوفير', 'title' => 'سوبر ماركت التوفير',
                'badge' => 'عرض الأسبوع', 'theme' => 'alt',
                'description' => 'خصومات على الأرز والسكر والزيت — أسعار الجملة لأهل القرية.',
                'cta' => 'شوف العرض', 'ends_in' => 3, 'featured' => true,
            ],
            [
                'place' => 'محل الحاج سيد للجزارة', 'title' => 'محل الحاج سيد للجزارة',
                'badge' => 'إعلان مميز', 'theme' => 'alt2',
                'description' => 'لحمة بلدي طازة يومياً — توصيل لحد البيت داخل تيره.',
                'cta' => 'التفاصيل', 'ends_in' => null, 'featured' => false,
            ],
            [
                'place' => 'ميكروباص خط المركز — كابتن محمود', 'title' => 'ميكروباص تيره — المركز',
                'badge' => 'إعلان مميز', 'theme' => 'alt',
                'description' => 'خط سير جديد كل نص ساعة من أمام الوحدة الصحية، من ٦ ص لـ ١٠ م.',
                'cta' => 'أرقام السواقين', 'ends_in' => null, 'featured' => false,
            ],
            [
                'place' => 'كافيه النيل', 'title' => 'كافيه النيل',
                'badge' => 'جديد', 'theme' => 'alt2',
                'description' => 'مشروب مجاني مع كل طلب بعد الضهر.',
                'cta' => 'التفاصيل', 'ends_in' => 21, 'featured' => false,
            ],
        ];

        foreach ($offers as $i => $data) {
            Offer::updateOrCreate(
                ['title' => $data['title']],
                [
                    'place_id' => Place::where('name', $data['place'])->value('id'),
                    'description' => $data['description'],
                    'badge' => $data['badge'],
                    'cta_label' => $data['cta'],
                    'theme' => $data['theme'],
                    'starts_at' => now()->subDays(2)->toDateString(),
                    'ends_at' => $data['ends_in'] ? now()->addDays($data['ends_in'])->toDateString() : null,
                    'is_featured' => $data['featured'],
                    'is_active' => true,
                    'sort_order' => $i + 1,
                ]
            );
        }
    }
}
