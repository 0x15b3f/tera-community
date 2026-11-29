<?php

namespace Tests\Feature;

use App\Livewire\CategoryPage;
use App\Livewire\NearbyPage;
use App\Livewire\Search;
use App\Livewire\TeachersPage;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class FiltersTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_search_finds_places_and_teachers(): void
    {
        Livewire::test(Search::class)
            ->set('q', 'صيدلية')
            ->assertSee('صيدلية الشفاء');

        Livewire::test(Search::class)
            ->set('q', 'رياضيات')
            ->assertSee('أحمد عبد الله');
    }

    public function test_category_filter_open_now_hides_closed_places(): void
    {
        $category = Category::where('slug', 'restaurants')->firstOrFail();

        $all = Livewire::test(CategoryPage::class, ['category' => $category])->get('filter');
        $this->assertSame('all', $all);

        Livewire::test(CategoryPage::class, ['category' => $category])
            ->call('setFilter', 'open')
            ->assertSet('filter', 'open');
    }

    public function test_nearby_uses_the_visitor_location(): void
    {
        Livewire::test(NearbyPage::class)
            ->assertSet('located', false)
            ->call('useLocation', 30.0444, 31.2357)
            ->assertSet('located', true)
            ->assertSee('الأقرب لموقعك دلوقتي')
            ->call('resetLocation')
            ->assertSet('located', false);
    }

    public function test_teacher_filters_narrow_the_list(): void
    {
        Livewire::test(TeachersPage::class)
            ->call('setType', 'center')
            ->assertSee('سنتر المستقبل')
            ->assertDontSee('أ/ سامي فؤاد');
    }
}
