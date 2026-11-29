<?php

namespace App\Livewire;

use App\Models\Place;
use App\Models\Teacher;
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
            $teachers = Teacher::active()->with('tags')->search($this->q)->get();
        }

        return view('livewire.search', [
            'places' => $places,
            'teachers' => $teachers,
        ])->layout('components.layouts.app', [
            'title' => 'بحث',
            'noindex' => true,
        ]);
    }
}
