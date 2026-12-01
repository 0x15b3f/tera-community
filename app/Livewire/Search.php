<?php

namespace App\Livewire;

use App\Models\Place;
use App\Models\Teacher;
use App\Support\SearchTerms;
use Livewire\Attributes\Url;
use Livewire\Component;

class Search extends Component
{
    #[Url(as: 'q', except: '')]
    public string $q = '';

    public function render()
    {
        $places = collect();
        $teachers = collect();

        if (mb_strlen(trim($this->q)) >= 1) {
            $lat = (float) setting('site.village_lat', '30.0444000');
            $lng = (float) setting('site.village_lng', '31.2357000');

            $places = Place::withDistance(
                Place::active()->with(['category', 'hours', 'tags'])->search($this->q)->get(),
                $lat,
                $lng
            );

            // Best match first, then the nearest of equally good matches.
            $places = Place::rankByMatch($places, $this->q)
                ->sort(fn (Place $a, Place $b) => [$b->match_score ?? 0, $a->distance ?? PHP_INT_MAX]
                    <=> [$a->match_score ?? 0, $b->distance ?? PHP_INT_MAX])
                ->values();

            $teachers = Teacher::active()->with('tags')->search($this->q)->get();
        }

        return view('livewire.search', [
            'places' => $places,
            'teachers' => $teachers,
            'topics' => SearchTerms::topics($this->q),
        ])->layout('components.layouts.app', [
            'title' => 'بحث',
            'noindex' => true,
        ]);
    }
}
