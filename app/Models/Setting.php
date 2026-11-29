<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    public const DEFAULTS = [
        'site.name' => 'تيره',
        'site.tagline' => 'دليل خدمات القرية',
        'site.hero_title' => 'كل خدمات قريتك في مكان واحد',
        'site.hero_sub' => 'مطاعم، عيادات، مدرسين، محلات وأكتر من ١٥٠ خدمة في تيره',
        'site.phone' => '',
        'site.whatsapp' => '',
        'site.village_lat' => '30.0444000',
        'site.village_lng' => '31.2357000',
        'about.intro' => 'تاريخ عريق وأهل طيبين — هنا هتلاقي حكاية قريتنا، إنجازاتها، وذكرى شهدائها الغاليين.',
        'martyrs.intro' => 'صفحة وفاء لأبناء تيره الذين ضحّوا بأرواحهم فداءً للوطن.',
        'admin.greeting_name' => 'إسماعيل',
    ];

    public static function get(string $key, ?string $default = null): ?string
    {
        $all = self::all_cached();

        return $all[$key] ?? $default ?? self::DEFAULTS[$key] ?? null;
    }

    public static function put(string $key, ?string $value): void
    {
        self::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget('settings.all');
    }

    public static function all_cached(): array
    {
        return Cache::rememberForever('settings.all', function () {
            return self::query()->pluck('value', 'key')->all();
        });
    }

    public static function flush(): void
    {
        Cache::forget('settings.all');
    }
}
