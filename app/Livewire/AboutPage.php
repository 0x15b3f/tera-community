<?php

namespace App\Livewire;

use App\Models\AboutItem;
use App\Models\Stat;
use Livewire\Component;

class AboutPage extends Component
{
    public function render()
    {
        return view('livewire.about-page', [
            'stats' => Stat::active()->get(),
            'timeline' => AboutItem::ofType('timeline')->get(),
            'achievements' => AboutItem::ofType('achievement')->get(),
        ])->layout('components.layouts.app', [
            'title' => 'عن القرية',
            'description' => 'تاريخ قرية تيره (تيرة) وإنجازاتها وأهم محطاتها، وصفحة وفاء لشهداء القرية.',
        ]);
    }
}
