<?php

namespace App\Livewire;

use App\Models\Offer;
use Livewire\Component;

class OffersPage extends Component
{
    public string $filter = 'all';

    public function setFilter(string $filter): void
    {
        $this->filter = $filter;
    }

    public function render()
    {
        $offers = Offer::live()->with('place.category')->ordered()->get();

        if ($this->filter === 'featured') {
            $offers = $offers->where('is_featured', true)->values();
        } elseif ($this->filter !== 'all') {
            $offers = $offers->filter(
                fn (Offer $offer) => $offer->place?->category?->slug === $this->filter
            )->values();
        }

        return view('livewire.offers-page', [
            'offers' => $offers,
            'filters' => [
                'all' => 'كل العروض',
                'restaurants' => 'مطاعم',
                'supermarkets' => 'سوبر ماركت',
                'featured' => 'إعلانات مميزة',
            ],
        ])->layout('components.layouts.app', [
            'title' => 'العروض',
            'description' => 'عروض وإعلانات محلات وخدمات قرية تيره (تيرة): خصومات وعروض اليوم من المطاعم والمحلات والسناتر.',
        ]);
    }
}
