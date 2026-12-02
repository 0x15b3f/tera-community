<?php

namespace App\Livewire;

use App\Models\Teacher;
use Livewire\Component;

class TeachersPage extends Component
{
    public string $type = 'all';

    public string $subject = 'all';

    public string $stage = 'all';

    public function mount(): void
    {
        // /teachers?type=private or ?type=center comes from the «مدرسين» and
        // «سناتر» tiles; anything else opens the full list.
        $type = (string) request('type', 'all');

        $this->type = in_array($type, ['private', 'center'], true) ? $type : 'all';
    }

    public function setType(string $type): void
    {
        $this->type = $type;
    }

    public function setSubject(string $subject): void
    {
        $this->subject = $subject;
    }

    public function setStage(string $stage): void
    {
        $this->stage = $stage;
    }

    public function render()
    {
        $teachers = Teacher::active()->with(['tags', 'slots'])->orderBy('sort_order')->get();

        if ($this->type !== 'all') {
            $teachers = $teachers->where('type', $this->type)->values();
        }

        if ($this->subject !== 'all') {
            $teachers = $teachers->filter(
                fn (Teacher $teacher) => str_contains($teacher->subject, $this->subject)
                    || $teacher->tags->contains(fn ($tag) => str_contains($tag->name, $this->subject))
            )->values();
        }

        if ($this->stage !== 'all') {
            $teachers = $teachers->filter(
                fn (Teacher $teacher) => str_contains($teacher->stages, $this->stage)
            )->values();
        }

        return view('livewire.teachers-page', [
            'teachers' => $teachers,
            'subjects' => ['all' => 'كل المواد', 'رياضيات' => 'رياضيات', 'عربي' => 'عربي', 'إنجليزي' => 'إنجليزي', 'علوم' => 'علوم'],
            'stages' => ['all' => 'كل المراحل', 'ابتدائي' => 'ابتدائي', 'إعدادي' => 'إعدادي', 'ثانوي' => 'ثانوي'],
        ])->layout('components.layouts.app', [
            'title' => 'المدرسين والسناتر',
            'description' => 'المدرسين وسناتر الدروس في قرية تيره (تيرة): المواد والمراحل والمواعيد وأرقام التواصل.',
            'noindex' => ! config('tera.index_directory'),
        ]);
    }
}
