<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Place;
use Livewire\Component;

class CategoryPage extends Component
{
    public Category $category;

    public string $filter = 'all';

    public string $q = '';

    public function mount(Category $category): void
    {
        $this->category = $category;

        // «مدرسين» and «سناتر» hold no places; their content is the teachers
        // page. Old links (shared, bookmarked, indexed) land here, so send
        // them on instead of showing an empty list.
        $teacherType = ['teachers' => 'private', 'centers' => 'center'][$category->slug] ?? null;

        if ($teacherType) {
            $this->redirectRoute('teachers', ['type' => $teacherType], navigate: true);
        }
    }

    public function setFilter(string $filter): void
    {
        $this->filter = $filter;
    }

    public function render()
    {
        $lat = (float) setting('site.village_lat', '30.0444000');
        $lng = (float) setting('site.village_lng', '31.2357000');

        $places = $this->category->places()
            ->where('is_active', true)
            ->with(['category', 'hours', 'tags'])
            ->search($this->q)
            ->get();

        if ($this->filter === 'open') {
            $places = $places->filter(fn (Place $place) => $place->isOpenNow());
        }

        $places = Place::withDistance($places, $lat, $lng);

        if ($this->filter === 'rated') {
            $places = $places->sortByDesc('rating')->values();
        }

        return view('livewire.category-page', [
            'places' => $places,
            'total' => $this->category->places()->where('is_active', true)->count(),
        ])->layout('components.layouts.app', [
            'title' => $this->category->name,
            'description' => $this->category->name.' في قرية تيره (تيرة): دليل كامل بالأماكن والأرقام والعناوين على الخريطة.',
            'canonical' => route('category', $this->category->slug),
            'noindex' => ! config('tera.index_directory'),
            'schema' => \App\Support\Seo::graph(
                [
                    '@type' => 'CollectionPage',
                    'name' => $this->category->name.' في قرية تيره',
                    'url' => route('category', $this->category->slug),
                    'inLanguage' => 'ar',
                ],
                \App\Support\Seo::breadcrumbs([
                    'الرئيسية' => url('/'),
                    $this->category->name => route('category', $this->category->slug),
                ])
            ),
        ]);
    }
}
