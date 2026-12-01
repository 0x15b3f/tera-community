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
        ])->layout('components.layouts.app', [
            'title' => 'الرئيسية',
            // Shared links carry a ?s= code; the canonical and og:url stay clean.
            'canonical' => url('/'),
            'fullTitle' => 'تيره (تيرة) — دليل خدمات قرية تيره: مطاعم، صيدليات، عيادات، مدرسين وأخبار',
            'description' => 'موقع قرية تيره (تيرة) الرسمي: دليل خدمات القرية في مكان واحد. مطاعم وكافيهات وصيدليات وعيادات ومدرسين وسناتر ومحلات موبايل ومواصلات وعروض وأخبار أهل تيره، وكل خدمة على الخريطة قريبة منك.',
            // What shows in a WhatsApp/Facebook preview of the site itself.
            'ogTitle' => 'تيره (تيرة) — دليل خدمات القرية',
            'ogDescription' => 'دليل خدمات قرية تيره (تيرة): مطاعم وصيدليات وعيادات ومدرسين وعروض وأخبار، وكل خدمة على الخريطة. افتح اللينك ونزّل تطبيق تيره على موبايلك.',
            'schema' => [
                '@context' => 'https://schema.org',
                '@graph' => [
                    [
                        '@type' => 'WebSite',
                        '@id' => url('/').'#website',
                        'url' => url('/'),
                        'name' => 'تيره — دليل خدمات القرية',
                        'alternateName' => ['تيرة', 'قرية تيره', 'دليل تيره', 'Tera', 'Tira'],
                        'inLanguage' => 'ar',
                        'potentialAction' => [
                            '@type' => 'SearchAction',
                            'target' => url('/search').'?q={search_term_string}',
                            'query-input' => 'required name=search_term_string',
                        ],
                    ],
                    [
                        '@type' => 'Organization',
                        '@id' => url('/').'#org',
                        'name' => 'دليل خدمات تيره',
                        'url' => url('/'),
                        'logo' => asset('icons/icon-512.png'),
                        'sameAs' => array_column(config('tera.facebook_pages', []), 'url'),
                    ],
                ],
            ],
        ]);
    }
}
