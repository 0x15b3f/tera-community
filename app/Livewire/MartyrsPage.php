<?php

namespace App\Livewire;

use App\Models\Martyr;
use Livewire\Component;

class MartyrsPage extends Component
{
    public function render()
    {
        return view('livewire.martyrs-page', [
            'martyrs' => Martyr::active()->get(),
        ])->layout('components.layouts.app', [
            'title' => 'الشهداء',
            'description' => 'صفحة وفاء لشهداء قرية تيره (تيرة): أسماء من ضحّوا بأرواحهم، نذكرهم ونفتخر بهم.',
        ]);
    }
}
