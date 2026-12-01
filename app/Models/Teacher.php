<?php

namespace App\Models;

use App\Support\SearchTerms;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Teacher extends Model
{
    use HasSlug;

    protected $fillable = [
        'name', 'slug', 'type', 'subject', 'stages', 'bio', 'phone', 'whatsapp',
        'address', 'lat', 'lng', 'rating', 'reviews_count', 'price_note',
        'icon', 'theme', 'accepting', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'rating' => 'decimal:1',
        'reviews_count' => 'integer',
        'lat' => 'float',
        'lng' => 'float',
        'accepting' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * "أ/ أحمد عبد الله" → "أحمد عبد الله" for a cleaner slug.
     */
    protected function slugSource(): string
    {
        $clean = preg_replace('/^\s*(أ|ا|م|د)?\s*\/\s*/u', '', (string) $this->name);

        return $clean ?: (string) $this->name;
    }

    public function slots(): HasMany
    {
        return $this->hasMany(TeacherSlot::class)->orderBy('day_of_week');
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

    public function getIconAttribute(?string $value): string
    {
        return $value ?: 'i-cap';
    }

    public function getThemeAttribute(?string $value): string
    {
        return $value ?: 't-purple';
    }

    public function typeLabel(): string
    {
        return $this->type === 'center' ? 'سنتر' : 'خصوصي';
    }

    public function typeClass(): string
    {
        return $this->type === 'center' ? 'center' : '';
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $terms = SearchTerms::terms($term);

        if ($terms === []) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($terms) {
            foreach ($terms as $term) {
                $like = '%'.$term.'%';

                $q->orWhereRaw(SearchTerms::sql('teachers.name').' LIKE ?', [$like])
                    ->orWhereRaw(SearchTerms::sql('teachers.subject').' LIKE ?', [$like])
                    ->orWhereRaw(SearchTerms::sql('teachers.stages').' LIKE ?', [$like])
                    ->orWhereHas('tags', fn (Builder $t) => $t->whereRaw(SearchTerms::sql('tags.name').' LIKE ?', [$like]));
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
