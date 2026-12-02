<?php

namespace App\Support;

use App\Models\Driver;
use App\Models\Offer;
use App\Models\Place;
use App\Models\Teacher;
use Illuminate\Support\Str;

/**
 * Everything that can get a QR card: places, teachers/centers, drivers and
 * offers. Each type knows how to list itself, find one record and describe it
 * (name, role label, tagline, public URL) so the same card templates work for
 * all of them. To add another type, add one entry in types(), list() and find().
 */
class QrSubjects
{
    public const DEFAULT = 'place';

    /** type => [tab label, empty-state text] */
    public static function types(): array
    {
        return [
            'place' => ['الأماكن', 'مفيش أماكن مطابقة.'],
            'teacher' => ['المدرسين والسناتر', 'مفيش مدرسين أو سناتر مطابقين.'],
            'driver' => ['السواقين', 'مفيش سواقين مطابقين.'],
            'offer' => ['العروض', 'مفيش عروض شغالة دلوقتي.'],
        ];
    }

    public static function exists(?string $type): bool
    {
        return is_string($type) && array_key_exists($type, self::types());
    }

    /** All records of a type as card descriptors, optionally filtered by a search term. */
    public static function list(string $type, string $term = '', string $category = ''): array
    {
        $term = trim($term);
        $like = '%'.$term.'%';

        $rows = match ($type) {
            'teacher' => Teacher::query()->where('is_active', true)
                ->when($term !== '', fn ($q) => $q->where(fn ($i) => $i->where('name', 'like', $like)->orWhere('subject', 'like', $like)))
                ->orderBy('name')->get(),
            'driver' => Driver::query()->where('is_active', true)
                ->when($term !== '', fn ($q) => $q->where(fn ($i) => $i->where('name', 'like', $like)->orWhere('line', 'like', $like)))
                ->orderBy('name')->get(),
            'offer' => Offer::query()->with('place')->live()
                ->when($term !== '', fn ($q) => $q->where(fn ($i) => $i->where('title', 'like', $like)->orWhere('description', 'like', $like)))
                ->ordered()->get(),
            default => Place::query()->with('category')
                ->where('is_active', true)->where('status', Place::STATUS_APPROVED)
                ->when($term !== '', fn ($q) => $q->where(fn ($i) => $i->where('name', 'like', $like)
                    ->orWhere('tagline', 'like', $like)
                    ->orWhereHas('category', fn ($c) => $c->where('name', 'like', $like))))
                ->when($category !== '', fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $category)))
                ->orderBy('name')->get(),
        };

        return $rows->map(fn ($model) => self::describe($type, $model))->all();
    }

    /** One record as a card descriptor, or null when it does not exist (or is hidden). */
    public static function find(string $type, string $key): ?object
    {
        $model = match ($type) {
            'teacher' => Teacher::query()->where('slug', $key)->first(),
            'driver' => Driver::query()->whereKey($key)->first(),
            'offer' => Offer::query()->with('place')->whereKey($key)->first(),
            'place' => Place::query()->with('category')->where('slug', $key)->first(),
            default => null,
        };

        return $model ? self::describe($type, $model) : null;
    }

    public static function describe(string $type, $model): object
    {
        $d = match ($type) {
            'teacher' => self::teacher($model),
            'driver' => self::driver($model),
            'offer' => self::offer($model),
            default => self::place($model),
        };

        $url = $d['url'];
        $host = preg_replace('#^www\.#', '', (string) parse_url($url, PHP_URL_HOST));
        $path = (string) parse_url($url, PHP_URL_PATH);

        return (object) ($d + [
            'type' => $type,
            'url' => $url,
            'host' => $host,
            'short' => $host.$path,
            'filename' => 'qr-'.$type.'-'.(Str::slug((string) $d['key']) ?: $model->getKey()),
        ]);
    }

    private static function place(Place $p): array
    {
        return [
            'key' => $p->slug,
            'name' => $p->name,
            'label' => $p->category->name ?? null,
            'icon' => $p->category->icon ?? 'pin',
            'tagline' => $p->tagline,
            'url' => route('place', $p->slug),
            'kicker' => 'بطاقة المكان',
            'noun' => 'المكان',
            'perks' => 'المواعيد • التليفون • المكان على الخريطة',
            'sub' => $p->category->name ?? 'بدون تصنيف',
        ];
    }

    private static function teacher(Teacher $t): array
    {
        $center = $t->type === 'center';

        return [
            'key' => $t->slug,
            'name' => $t->name,
            'label' => $center ? 'سنتر تعليمي' : 'مدرس خصوصي',
            'icon' => preg_replace('/^i-/', '', $t->icon),
            'tagline' => $t->subject,
            'url' => route('teacher', $t->slug),
            'kicker' => $center ? 'بطاقة السنتر' : 'بطاقة المدرس',
            'noun' => $center ? 'السنتر' : 'المدرس',
            'perks' => 'المواد • المواعيد • التليفون',
            'sub' => ($center ? 'سنتر' : 'مدرس').($t->subject ? ' · '.$t->subject : ''),
        ];
    }

    private static function driver(Driver $d): array
    {
        return [
            'key' => (string) $d->getKey(),
            'name' => $d->name,
            'label' => 'سواق مواصلات',
            'icon' => 'bus',
            'tagline' => $d->line,
            'url' => route('order', $d),
            'kicker' => 'بطاقة السواق',
            'noun' => 'السواق',
            'perks' => 'الخط • التليفون • اطلب أوردر',
            'sub' => 'سواق'.($d->line ? ' · '.Str::limit($d->line, 40) : ''),
        ];
    }

    private static function offer(Offer $o): array
    {
        // An offer has no page of its own: send people to its place, or the offers page.
        $url = $o->place ? route('place', $o->place->slug) : route('offers');

        return [
            'key' => (string) $o->getKey(),
            'name' => $o->title,
            'label' => $o->badge ?: 'عرض',
            'icon' => 'tag',
            'tagline' => $o->description ? Str::limit($o->description, 90) : ($o->place->name ?? null),
            'url' => $url,
            'kicker' => 'بطاقة العرض',
            'noun' => 'العرض',
            'perks' => 'التفاصيل • المكان • التليفون',
            'sub' => 'عرض'.($o->place ? ' · '.$o->place->name : ''),
        ];
    }
}
