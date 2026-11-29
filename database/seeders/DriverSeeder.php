<?php

namespace Database\Seeders;

use App\Models\Driver;
use Illuminate\Database\Seeder;

class DriverSeeder extends Seeder
{
    public function run(): void
    {
        $drivers = [
            ['كابتن محمود عبد العال', 'تيره — المركز', '01001234901', 'كل نص ساعة من ٦ ص لـ ١٠ م، من أمام الوحدة الصحية'],
            ['كابتن رمضان السيد', 'تيره — طنطا', '01112345902', 'من ٧ ص، وآخر عربية ٦ م'],
            ['كابتن سيد أبو دومة', 'تيره — المحلة', '01223456903', 'حسب الطلب، بيكلمك قبلها بيوم'],
        ];

        foreach ($drivers as $i => [$name, $line, $phone, $note]) {
            Driver::updateOrCreate(['phone' => $phone], [
                'name' => $name, 'line' => $line, 'whatsapp' => $phone, 'note' => $note,
                'is_active' => true, 'sort_order' => $i + 1,
            ]);
        }
    }
}
