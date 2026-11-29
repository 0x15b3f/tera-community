<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Offer;
use App\Models\Place;
use App\Models\Post;
use App\Models\Teacher;
use Livewire\Component;

class Home extends Component
{
    public function render()
    {
        $lat = (float) setting('site.village_lat', '30.0444000');
        $lng = (float) setting('site.village_lng', '31.2357000');

        $places = Place::active()->with(['category', 'hours', 'tags'])->get();

        return view('livewire.home', [
            'categories' => Category::active()->ordered()
                ->withCount(['places' => fn ($q) => $q->where('is_active', true)])
                ->get(),
            'offers' => Offer::live()->with('place')->ordered()->take(6)->get(),
            'nearby' => Place::withDistance($places, $lat, $lng)->take(3),
            'latestPost' => Post::published()->first(),
            'placesCount' => $places->count(),
            'teachersCount' => Teacher::active()->count(),
        ])->layout('components.layouts.app', ['title' => 'الرئيسية']);
    }
}
