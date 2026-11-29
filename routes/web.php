<?php

use App\Livewire\Admin\AboutContent;
use App\Livewire\Admin\Categories;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\Drivers;
use App\Livewire\Admin\Login;
use App\Livewire\Admin\Martyrs;
use App\Livewire\Admin\Messages;
use App\Livewire\Admin\Offers;
use App\Livewire\Admin\Places;
use App\Livewire\Admin\Posts;
use App\Livewire\Admin\Settings;
use App\Livewire\Admin\Teachers;
use App\Livewire\AboutPage;
use App\Livewire\CategoryPage;
use App\Livewire\CommunityPage;
use App\Livewire\ContactPage;
use App\Livewire\DriversPage;
use App\Livewire\FacebookPage;
use App\Livewire\Home;
use App\Livewire\MartyrsPage;
use App\Livewire\MorePage;
use App\Livewire\NearbyPage;
use App\Livewire\OffersPage;
use App\Livewire\PlacePage;
use App\Livewire\Search;
use App\Livewire\TeacherPage;
use App\Livewire\TeachersPage;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public screens (Livewire full-page components)
|--------------------------------------------------------------------------
*/
Route::get('/', Home::class)->name('home');
Route::get('/search', Search::class)->name('search');
Route::get('/more', MorePage::class)->name('more');
Route::get('/nearby', NearbyPage::class)->name('nearby');
Route::get('/offers', OffersPage::class)->name('offers');
Route::get('/community', CommunityPage::class)->name('community');
Route::get('/facebook', FacebookPage::class)->name('facebook');
Route::get('/about', AboutPage::class)->name('about');
Route::get('/martyrs', MartyrsPage::class)->name('martyrs');
Route::get('/teachers', TeachersPage::class)->name('teachers');
Route::get('/drivers', DriversPage::class)->name('drivers');
Route::get('/contact', ContactPage::class)->name('contact');

Route::get('/c/{category}', CategoryPage::class)->name('category');
Route::get('/p/{place}', PlacePage::class)->name('place');
Route::get('/store/{place}', PlacePage::class)->name('store');
Route::get('/t/{teacher}', TeacherPage::class)->name('teacher');

// Shortcuts that open a category directly (links from the old design).
Route::get('/eservices', CategoryPage::class)->defaults('category', 'eservices')->name('eservices');
Route::get('/mobile', CategoryPage::class)->defaults('category', 'mobile')->name('mobile');
Route::get('/attara', CategoryPage::class)->defaults('category', 'attara')->name('attara');
Route::get('/ads', CategoryPage::class)->defaults('category', 'ads')->name('ads');

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/
Route::get('/admin/login', Login::class)->name('login');

Route::post('/admin/logout', function () {
    auth()->logout();
    session()->invalidate();
    session()->regenerateToken();

    return redirect()->route('home');
})->name('logout');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', Dashboard::class)->name('dashboard');
    Route::get('/places', Places::class)->name('places');
    Route::get('/categories', Categories::class)->name('categories');
    Route::get('/teachers', Teachers::class)->name('teachers');
    Route::get('/offers', Offers::class)->name('offers');
    Route::get('/posts', Posts::class)->name('posts');
    Route::get('/martyrs', Martyrs::class)->name('martyrs');
    Route::get('/drivers', Drivers::class)->name('drivers');
    Route::get('/about', AboutContent::class)->name('about');
    Route::get('/messages', Messages::class)->name('messages');
    Route::get('/settings', Settings::class)->name('settings');
});
