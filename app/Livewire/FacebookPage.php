<?php

namespace App\Livewire;

use Livewire\Component;

class FacebookPage extends Component
{
    public function render()
    {
        return view('livewire.facebook-page', [
            'pages' => config('tera.facebook_pages', []),
        ])->layout('components.layouts.app', [
            'title' => 'أخبار فيسبوك',
            'description' => 'آخر منشورات صفحات قرية تيره (تيرة) الرسمية على فيسبوك، جوه موقع دليل خدمات تيره.',
        ]);
    }
}
