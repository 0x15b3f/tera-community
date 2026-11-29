<?php

namespace App\Livewire;

use App\Models\Place;
use App\Models\Teacher;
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
        ]);
    }
}
