<?php

namespace App\Livewire;

use App\Models\Place;
use App\Models\Teacher;
use App\Support\Seo;
use Livewire\Component;

class TeacherPage extends Component
{
    public Teacher $teacher;

    public function mount(Teacher $teacher): void
    {
        abort_unless($teacher->is_active, 404);

        $this->teacher = $teacher->load(['tags', 'slots']);
    }

    public function render()
    {
        $lat = (float) setting('site.village_lat', '30.0444000');
        $lng = (float) setting('site.village_lng', '31.2357000');

        $distance = $this->teacher->lat && $this->teacher->lng
            ? (int) round(Place::haversine($lat, $lng, $this->teacher->lat, $this->teacher->lng))
            : null;

        return view('livewire.teacher-page', [
            'teacher' => $this->teacher,
            'distance' => $distance,
        ])->layout('components.layouts.app', [
            'title' => $this->teacher->name,
            'description' => $this->teacher->name.' — '.($this->teacher->subject ?: 'مدرس').' في قرية تيره (تيرة). المراحل والمواعيد وطرق التواصل.',
            'canonical' => route('teacher', $this->teacher->slug),
            'noindex' => ! config('tera.index_directory'),
            'ogType' => 'profile',
            'schema' => $this->schema(),
        ]);
    }

    /** A center is an EducationalOrganization, a private teacher is a Person. */
    private function schema(): array
    {
        $t = $this->teacher;
        $url = route('teacher', $t->slug);
        $common = [
            '@id' => $url.'#teacher',
            'name' => $t->name,
            'url' => $url,
            'description' => $t->bio ?: ($t->subject ? $t->name.' — '.$t->subject.' في قرية تيره (تيرة).' : null),
            'telephone' => $t->phone ?: null,
        ];

        $node = $t->type === 'center'
            ? $common + [
                '@type' => 'EducationalOrganization',
                'address' => array_filter([
                    '@type' => 'PostalAddress',
                    'streetAddress' => $t->address ?: null,
                    'addressLocality' => 'تيره',
                    'addressCountry' => 'EG',
                ]),
                'geo' => ($t->lat && $t->lng) ? ['@type' => 'GeoCoordinates', 'latitude' => $t->lat, 'longitude' => $t->lng] : null,
            ]
            : $common + [
                '@type' => 'Person',
                'jobTitle' => $t->subject ? 'مدرس '.$t->subject : 'مدرس',
                'knowsAbout' => $t->subject ?: null,
                'workLocation' => ['@type' => 'Place', 'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'تيره', 'addressCountry' => 'EG']],
            ];

        return Seo::graph(
            array_filter($node, fn ($v) => $v !== null && $v !== ''),
            Seo::breadcrumbs([
                'الرئيسية' => url('/'),
                'المدرسين والسناتر' => route('teachers'),
                $t->name => $url,
            ])
        );
    }
}
