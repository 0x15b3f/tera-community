<?php

namespace App\Livewire\Admin;

use App\Models\DriverOrder;
use App\Models\Message;
use App\Models\Offer;
use App\Models\PageView;
use App\Models\Place;
use App\Models\PlaceReport;
use App\Models\Post;
use App\Models\Teacher;
use App\Livewire\Admin\Concerns\RequiresAdmin;
use Livewire\Component;

class Dashboard extends Component
{
    use RequiresAdmin;

    public function render()
    {
        return view('livewire.admin.dashboard', [
            'placesCount' => Place::count(),
            'offersCount' => Offer::live()->count(),
            'postsCount' => Post::where('is_published', true)->count(),
            'teachersCount' => Teacher::count(),
            'viewsToday' => PageView::whereDate('created_at', today())->count(),
            'newMessages' => Message::new()->count(),
            'pendingPlaces' => Place::pending()->count(),
            'openReports' => PlaceReport::whereNull('handled_at')->count(),
            'newOrders' => DriverOrder::where('status', 'new')->count(),
            'latestPlaces' => Place::with('category')->latest('updated_at')->take(8)->get(),
        ])->layout('components.layouts.admin', ['title' => 'لوحة التحكم']);
    }
}
