<?php

namespace App\Livewire;

use App\Models\Place;
use Livewire\Component;

class NearbyPage extends Component
{
    public ?float $lat = null;

    public ?float $lng = null;

    public bool $located = false;

    public bool $onlyOpen = false;

    public function mount(): void
    {
        $this->onlyOpen = request()->boolean('open');
    }

    public function useLocation(float $lat, float $lng): void
    {
        $this->lat = $lat;
        $this->lng = $lng;
        $this->located = true;
    }

    public function resetLocation(): void
    {
        $this->lat = null;
        $this->lng = null;
        $this->located = false;
    }

    public function render()
    {
        $lat = $this->lat ?? (float) setting('site.village_lat', '30.0444000');
        $lng = $this->lng ?? (float) setting('site.village_lng', '31.2357000');

        $places = Place::active()->with(['category', 'hours', 'tags'])->get();

        if ($this->onlyOpen) {
            $places = $places->filter(fn (Place $place) => $place->isOpenNow());
        }

        $places = Place::withDistance($places, $lat, $lng);

        return view('livewire.nearby-page', [
            'places' => $places,
            'top' => $places->take(3),
            'centerLat' => $lat,
            'centerLng' => $lng,
        ])->layout('components.layouts.app', [
            'title' => 'حواليك',
            'description' => 'اعرف أقرب الخدمات ليك في قرية تيره على الخريطة: مطاعم وصيدليات وعيادات ومحلات، والمفتوح دلوقتي.',
        ]);
    }
}
