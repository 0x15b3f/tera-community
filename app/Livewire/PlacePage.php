<?php

namespace App\Livewire;

use App\Models\Place;
use Livewire\Component;

class PlacePage extends Component
{
    public Place $place;

    public function mount(Place $place): void
    {
        abort_unless($place->is_active, 404);

        $this->place = $place->load(['category', 'hours', 'tags', 'photos', 'offers']);
    }

    public function render()
    {
        $lat = (float) setting('site.village_lat', '30.0444000');
        $lng = (float) setting('site.village_lng', '31.2357000');

        $distance = $this->place->lat && $this->place->lng
            ? (int) round(Place::haversine($lat, $lng, $this->place->lat, $this->place->lng))
            : null;

        $related = Place::active()
            ->where('category_id', $this->place->category_id)
            ->whereKeyNot($this->place->id)
            ->with(['category', 'hours', 'tags'])
            ->take(4)
            ->get();

        return view('livewire.place-page', [
            'place' => $this->place,
            'status' => $this->place->statusLabel(),
            'distance' => $distance,
            'related' => Place::withDistance($related, $lat, $lng),
        ])->layout('components.layouts.app', [
            'title' => $this->place->name,
            'description' => $this->place->name.' — '.($this->place->tagline ?: ($this->place->category?->name ?? 'خدمة')).' في قرية تيره (تيرة). '.($this->place->address ? 'العنوان: '.$this->place->address.'. ' : '').'الأرقام ومواعيد العمل والموقع على الخريطة.',
            'canonical' => route('place', $this->place->slug),
            'noindex' => ! config('tera.index_directory'),
            'ogType' => 'place',
            'schema' => array_filter([
                '@context' => 'https://schema.org',
                '@type' => 'LocalBusiness',
                'name' => $this->place->name,
                'description' => $this->place->tagline ?: $this->place->description,
                'url' => route('place', $this->place->slug),
                'telephone' => $this->place->phone ?: null,
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => $this->place->address ?: null,
                    'addressLocality' => 'تيره',
                    'addressCountry' => 'EG',
                ],
                'geo' => ($this->place->lat && $this->place->lng) ? [
                    '@type' => 'GeoCoordinates',
                    'latitude' => $this->place->lat,
                    'longitude' => $this->place->lng,
                ] : null,
                'aggregateRating' => ($this->place->reviews_count > 0) ? [
                    '@type' => 'AggregateRating',
                    'ratingValue' => (float) $this->place->rating,
                    'reviewCount' => $this->place->reviews_count,
                ] : null,
            ]),
        ]);
    }
}
