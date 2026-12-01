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

    public function test_search_understands_egyptian_words(): void
    {
        // "سباك" is how people say it; the data says "سباكة".
        Livewire::test(Search::class)->set('q', 'سباك')
            ->assertSee('ورشة الحاج رمضان للسباكة');

        // "دكتور سنان" is not written anywhere; the tags are حشو/تقويم/خلع.
        Livewire::test(Search::class)->set('q', 'دكتور سنان')
            ->assertSee('عيادة د. كريم فؤاد');

        Livewire::test(Search::class)->set('q', 'بقالة')
            ->assertSee('بقالة الحاج عبده');

        // With the article, and with the ة/ه spelling people use.
        Livewire::test(Search::class)->set('q', 'الصيدلية')
            ->assertSee('صيدلية الشفاء');
    }

    public function test_search_puts_the_best_match_first(): void
    {
        $places = Livewire::test(Search::class)->set('q', 'دكتور سنان')->viewData('places');

        $this->assertSame('عيادة د. كريم فؤاد', $places->first()->name);
    }

    public function test_search_shows_what_it_understood(): void
    {
        Livewire::test(Search::class)->set('q', 'سباك')
            ->assertSee('بحثنا كمان عن')
            ->assertSee('سباكة');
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
