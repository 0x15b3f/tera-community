<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'title' => 'افتتاح وحدة الإسعاف الجديدة بالقرية', 'author' => 'مجتمع تيره', 'kind' => 'news',
                'source' => 'منقول من صفحة القرية على فيسبوك', 'likes' => 245, 'comments' => 38, 'hours' => 2,
                'body' => 'تم افتتاح وحدة الإسعاف الجديدة بالوحدة الصحية، وبتستقبل الحالات على مدار ٢٤ ساعة. ألف مبروك لأهل القرية، وشكراً لكل اللي ساهموا.',
            ],
            [
                'title' => 'مفقود: محفظة بني في السوق', 'author' => 'أهالي تيره', 'kind' => 'lost',
                'source' => null, 'likes' => 0, 'comments' => 12, 'hours' => 5,
                'body' => 'مفقود: محفظة بني فيها بطاقة باسم م. ع، ضاعت في منطقة السوق. اللي يلاقيها يبعت على واتساب الرقم المسجل.',
            ],
            [
                'title' => 'مطلوب سباك لشغل في عمارتين', 'author' => 'مقاولات الحاج رمضان', 'kind' => 'job',
                'source' => null, 'likes' => 46, 'comments' => 9, 'hours' => 26,
                'body' => 'مطلوب سباك محترف لشغل في عمارتين بالقرية، شغل يومية وتسوية فورية. التواصل من صفحة المكان.',
            ],
            [
                'title' => 'نتيجة الشهادة الإعدادية ظهرت', 'author' => 'صفحة أخبار تيره', 'kind' => 'facebook',
                'source' => 'منقول من فيسبوك', 'likes' => 510, 'comments' => 64, 'hours' => 49,
                'body' => 'نتيجة الشهادة الإعدادية ظهرت — مبروك لكل الناجحين من ولادنا، ونسبة النجاح في مدرسة القرية ٩٢٪ السنة دي.',
            ],
        ];

        foreach ($posts as $data) {
            Post::updateOrCreate(
                ['title' => $data['title']],
                [
                    'author' => $data['author'],
                    'kind' => $data['kind'],
                    'body' => $data['body'],
                    'source' => $data['source'],
                    'likes' => $data['likes'],
                    'comments_count' => $data['comments'],
                    'is_published' => true,
                    'published_at' => now()->subHours($data['hours']),
                ]
            );
        }
    }
}
