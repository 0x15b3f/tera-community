<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\Teacher;
use Illuminate\Database\Seeder;

class TeacherSeeder extends Seeder
{
    public function run(): void
    {
        $lat = (float) Setting::get('site.village_lat', '30.0444000');
        $lng = (float) Setting::get('site.village_lng', '31.2357000');

        $teachers = [
            [
                'name' => 'أ/ أحمد عبد الله', 'type' => 'private', 'subject' => 'رياضيات وهندسة',
                'stages' => 'إعدادي وثانوي', 'price_note' => '٥٠ ج / الحصة', 'rating' => 4.9, 'reviews' => 86,
                'address' => 'بيت المدرس — شارع المدرسة الإعدادية، تيره', 'phone' => '01001234001',
                'd_lat' => -0.0047, 'd_lng' => 0.0061, 'theme' => 't-blue',
                'bio' => 'مدرس رياضيات لمرحلتي الإعدادي والثانوي، خبرة ١٢ سنة في تيره والمركز. المجموعات صغيرة (٨ طلاب كحد أقصى)، ومتابعة أسبوعية مع ولي الأمر على الواتساب.',
                'tags' => ['رياضيات', 'هندسة', 'إحصاء', 'المرحلة الإعدادية', 'ثانوي عام'],
                'slots' => [[6, '٤:٠٠ م — مجموعة ٣ إعدادي'], [2, '٥:٠٠ م — أولى ثانوي'], [4, '٦:٠٠ م — تالتة ثانوي'], [5, '١٢:٠٠ م — مراجعة عامة']],
            ],
            [
                'name' => 'سنتر المستقبل', 'type' => 'center', 'subject' => 'كل المواد',
                'stages' => 'ابتدائي لثانوي', 'price_note' => 'اشتراك شهري', 'rating' => 4.7, 'reviews' => 124,
                'address' => 'شارع السوق، فوق ماركت الأسرة — تيره', 'phone' => '01112345002',
                'd_lat' => 0.0097, 'd_lng' => -0.0043, 'theme' => 't-teal',
                'bio' => 'سنتر دروس بكل المواد من الابتدائي للثانوي، مجموعات يومية بعد الضهر، ومدرسين متخصصين لكل مادة.',
                'tags' => ['كل المواد', 'ابتدائي', 'إعدادي', 'ثانوي', 'مجموعات يومية'],
                'slots' => [[0, '٢:٠٠ م — مجموعات ابتدائي'], [1, '٤:٠٠ م — مجموعات إعدادي'], [2, '٦:٠٠ م — مجموعات ثانوي'], [3, '٤:٠٠ م — مجموعات إعدادي']],
            ],
            [
                'name' => 'أ/ منى السيد', 'type' => 'private', 'subject' => 'لغة إنجليزية',
                'stages' => 'إعدادي وثانوي', 'price_note' => '٤٠ ج / الحصة', 'rating' => 4.8, 'reviews' => 61,
                'address' => 'شارع الوحدة الصحية، الدور الأول — تيره', 'phone' => '01223456003',
                'd_lat' => -0.0036, 'd_lng' => -0.0071, 'theme' => 't-purple',
                'bio' => 'مدرسة لغة إنجليزية، تأسيس ومراجعات نهائية، وتدريبات على الامتحانات الجديدة.',
                'tags' => ['لغة إنجليزية', 'تأسيس', 'مراجعات', 'إعدادي', 'ثانوي'],
                'slots' => [[0, '٥:٠٠ م — إعدادي'], [3, '٥:٠٠ م — ثانوي']],
            ],
            [
                'name' => 'سنتر النور', 'type' => 'center', 'subject' => 'رياضيات وعلوم',
                'stages' => 'ثانوي', 'price_note' => '٣٠ ج / الحصة', 'rating' => 4.5, 'reviews' => 48,
                'address' => 'شارع المدرسة الثانوية — تيره', 'phone' => '01034567004',
                'd_lat' => -0.0081, 'd_lng' => 0.0106, 'theme' => 't-amber',
                'bio' => 'سنتر متخصص في الرياضيات والعلوم للمرحلة الثانوية، ومراجعات ليلة الامتحان.',
                'tags' => ['رياضيات', 'علوم', 'فيزياء', 'كيمياء', 'ثانوي'],
                'slots' => [[6, '٤:٠٠ م — أولى ثانوي'], [1, '٦:٠٠ م — تانية ثانوي'], [3, '٦:٠٠ م — تالتة ثانوي']],
            ],
            [
                'name' => 'أ/ سامي فؤاد', 'type' => 'private', 'subject' => 'لغة عربية',
                'stages' => 'ابتدائي وإعدادي', 'price_note' => '٣٥ ج / الحصة', 'rating' => 4.6, 'reviews' => 52,
                'address' => 'شارع الجامع الكبير — تيره', 'phone' => '01145678005',
                'd_lat' => 0.0069, 'd_lng' => 0.0087, 'theme' => 't-brown',
                'bio' => 'مدرس لغة عربية: نحو وبلاغة وتعبير، ومتابعة القراءة والإملاء للابتدائي.',
                'tags' => ['لغة عربية', 'نحو', 'بلاغة', 'تعبير', 'ابتدائي'],
                'slots' => [[4, '٤:٠٠ م — ابتدائي'], [5, '٢:٠٠ م — إعدادي']],
            ],
            [
                'name' => 'أ/ محمود الشريف', 'type' => 'private', 'subject' => 'فيزياء وكيمياء',
                'stages' => 'ثانوي', 'price_note' => '٦٠ ج / الحصة', 'rating' => 4.8, 'reviews' => 39,
                'address' => 'شارع العمارات الجديدة — تيره', 'phone' => '01256789006',
                'd_lat' => 0.0122, 'd_lng' => 0.0041, 'theme' => 't-blue',
                'bio' => 'مدرس فيزياء وكيمياء للثانوي، حل مسائل وتدريب على امتحانات النظام الجديد.',
                'tags' => ['فيزياء', 'كيمياء', 'ثانوي', 'حل مسائل'],
                'slots' => [[6, '٦:٠٠ م — تانية ثانوي'], [2, '٧:٣٠ م — تالتة ثانوي']],
            ],
        ];

        foreach ($teachers as $i => $data) {
            $teacher = Teacher::updateOrCreate(
                ['name' => $data['name']],
                [
                    'type' => $data['type'],
                    'subject' => $data['subject'],
                    'stages' => $data['stages'],
                    'bio' => $data['bio'],
                    'phone' => $data['phone'],
                    'whatsapp' => $data['phone'],
                    'address' => $data['address'],
                    'lat' => $lat + $data['d_lat'],
                    'lng' => $lng + $data['d_lng'],
                    'rating' => $data['rating'],
                    'reviews_count' => $data['reviews'],
                    'price_note' => $data['price_note'],
                    'icon' => $data['type'] === 'center' ? 'i-school' : 'i-cap',
                    'theme' => $data['theme'],
                    'accepting' => true,
                    'is_active' => true,
                    'sort_order' => $i + 1,
                ]
            );

            $teacher->tags()->delete();
            foreach ($data['tags'] as $order => $tag) {
                $teacher->tags()->create(['name' => $tag, 'sort_order' => $order]);
            }

            $teacher->slots()->delete();
            foreach ($data['slots'] as [$day, $label]) {
                $teacher->slots()->create(['day_of_week' => $day, 'time_label' => $label]);
            }
        }
    }
}
