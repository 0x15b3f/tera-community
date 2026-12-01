<?php

namespace App\Models;

use App\Support\SearchTerms;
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
        'status', 'submitter_name', 'submitter_phone', 'submitted_at',
    ];

    protected $casts = [
        'rating' => 'decimal:1',
        'reviews_count' => 'integer',
        'lat' => 'float',
        'lng' => 'float',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'submitted_at' => 'datetime',
    ];

    public const STATUS_APPROVED = 'approved';

    public const STATUS_PENDING = 'pending';

    public const STATUS_REJECTED = 'rejected';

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

    /**
     * Only what the public may see: approved by an admin and switched on.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->where('status', self::STATUS_APPROVED);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(PlaceReport::class);
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function reviewLabel(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'قيد المراجعة',
            self::STATUS_REJECTED => 'مرفوض',
            default => $this->is_active ? 'ظاهر' : 'مخفي',
        };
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

    /**
     * Egyptian-Arabic aware search: "سباك" also finds "سباكة", "دكتور سنان"
     * also finds the tags حشو/تقويم/خلع, and so on. See App\Support\SearchTerms.
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $terms = SearchTerms::terms($term);

        if ($terms === []) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($terms) {
            foreach ($terms as $term) {
                $like = '%'.$term.'%';

                $q->orWhereRaw(SearchTerms::sql('places.name').' LIKE ?', [$like])
                    ->orWhereRaw(SearchTerms::sql('places.tagline').' LIKE ?', [$like])
                    ->orWhereRaw(SearchTerms::sql('places.description').' LIKE ?', [$like])
                    ->orWhereHas('category', fn (Builder $c) => $c->whereRaw(SearchTerms::sql('categories.name').' LIKE ?', [$like]))
                    ->orWhereHas('tags', fn (Builder $t) => $t->whereRaw(SearchTerms::sql('tags.name').' LIKE ?', [$like]));
            }
        });
    }

    /**
     * Count how many of the searched words each place answers to, so the best
     * match comes first ("دكتور سنان" puts the dentist above the clinics).
     */
    public static function rankByMatch(Collection $places, ?string $query): Collection
    {
        $terms = SearchTerms::terms($query);

        if ($terms === []) {
            return $places;
        }

        return $places->each(function (Place $place) use ($terms) {
            $haystack = SearchTerms::normalize(implode(' ', array_filter([
                $place->name,
                $place->tagline,
                $place->description,
                $place->category?->name,
                $place->tags->pluck('name')->implode(' '),
            ])));

            $place->match_score = count(array_filter($terms, fn (string $t) => str_contains($haystack, $t)));
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
