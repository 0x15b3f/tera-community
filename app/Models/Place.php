<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Collection;

class Place extends Model
{
    use HasSlug;

    protected $fillable = [
        'category_id', 'name', 'slug', 'tagline', 'description', 'address',
        'phone', 'whatsapp', 'lat', 'lng', 'rating', 'reviews_count',
        'icon', 'theme', 'is_featured', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'rating' => 'decimal:1',
        'reviews_count' => 'integer',
        'lat' => 'float',
        'lng' => 'float',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function hours(): HasMany
    {
        return $this->hasMany(OpeningHour::class)->orderBy('day_of_week');
    }

    public function offers(): HasMany
    {
        return $this->hasMany(Offer::class);
    }

    public function tags(): MorphMany
    {
        return $this->morphMany(Tag::class, 'taggable');
    }

    public function photos(): MorphMany
    {
        return $this->morphMany(Photo::class, 'photoable')->orderBy('sort_order');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function getIconAttribute(?string $value): string
    {
        return $value ?: 'i-pin';
    }

    public function getThemeAttribute(?string $value): string
    {
        return $value ?: 't-green';
    }

    /**
     * "مفتوح الآن" / "مغلق الآن" / "يغلق ١١م" depending on today's hours.
     */
    public function statusLabel(?Carbon $now = null): array
    {
        $now ??= Carbon::now();
        $today = $this->hours->firstWhere('day_of_week', (int) $now->dayOfWeek);

        if (! $today || $today->is_closed || ! $today->opens_at || ! $today->closes_at) {
            return ['open' => false, 'label' => 'مغلق الآن'];
        }

        $open = Carbon::parse($now->toDateString().' '.$today->opens_at);
        $close = Carbon::parse($now->toDateString().' '.$today->closes_at);

        if ($close->lessThan($open)) {
            $close->addDay();
        }

        if ($now->between($open, $close)) {
            return ['open' => true, 'label' => 'مفتوح'];
        }

        return ['open' => false, 'label' => 'مغلق الآن'];
    }

    public function isOpenNow(?Carbon $now = null): bool
    {
        return $this->statusLabel($now)['open'];
    }

    /**
     * Sort a collection by distance from a point and attach a `distance` (meters) attribute.
     */
    public static function withDistance(Collection $places, float $lat, float $lng): Collection
    {
        return $places->each(function (Place $place) use ($lat, $lng) {
            $place->distance = $place->lat && $place->lng
                ? (int) round(self::haversine($lat, $lng, $place->lat, $place->lng))
                : null;
        })->sortBy(fn (Place $p) => $p->distance ?? PHP_INT_MAX)->values();
    }

    public static function haversine(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earth = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return 2 * $earth * asin(min(1, sqrt($a)));
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('name', 'like', "%{$term}%")
                ->orWhere('tagline', 'like', "%{$term}%")
                ->orWhere('description', 'like', "%{$term}%")
                ->orWhereHas('category', fn (Builder $c) => $c->where('name', 'like', "%{$term}%"))
                ->orWhereHas('tags', fn (Builder $t) => $t->where('name', 'like', "%{$term}%"));
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
