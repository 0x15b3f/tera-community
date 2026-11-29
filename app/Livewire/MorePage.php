<?php

namespace App\Livewire;

use App\Models\Category;
use Livewire\Component;

class MorePage extends Component
{
    public function render()
    {
        return view('livewire.more-page', [
            'categories' => Category::active()->ordered()
                ->withCount(['places' => fn ($q) => $q->where('is_active', true)])
                ->get(),
        ])->layout('components.layouts.app', [
            'title' => 'المزيد',
            'noindex' => true,
        ]);
    }
}
