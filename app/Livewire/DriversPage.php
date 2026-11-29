<?php

namespace App\Livewire;

use App\Models\Driver;
use Livewire\Component;

class DriversPage extends Component
{
    public function render()
    {
        return view('livewire.drivers-page', [
            'drivers' => Driver::active()->get(),
        ])->layout('components.layouts.app', [
            'title' => 'سواقين المواصلات',
            'description' => 'أرقام سواقين المواصلات في قرية تيره (تيرة) وخطوطهم ومواعيدهم.',
            'noindex' => ! config('tera.index_directory'),
        ]);
    }
}
