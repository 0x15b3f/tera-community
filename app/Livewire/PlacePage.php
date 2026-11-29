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
        ])->layout('components.layouts.app', ['title' => $this->place->name]);
    }
}
