<?php

namespace Tests\Feature;

use App\Models\Place;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_sitemap_lists_home(): void
    {
        $this->get('/sitemap.xml')->assertOk()->assertSee('<urlset', false)->assertSee(url('/'), false);
    }

    public function test_home_has_canonical_and_website_schema(): void
    {
        $this->get('/')->assertOk()->assertSee('rel="canonical"', false)->assertSee('"@type":"WebSite"', false);
    }

    public function test_directory_stays_out_of_sitemap_until_enabled(): void
    {
        config(['tera.index_directory' => false]);
        $this->get('/sitemap.xml')->assertDontSee('/p/', false);
    }

    public function test_home_has_a_large_share_card(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('property="og:title" content="تيره (تيرة) — دليل خدمات القرية"', false)
            ->assertSee('property="og:image" content="'.asset('images/og-cover.png').'"', false)
            ->assertSee('property="og:image:width" content="1200"', false)
            ->assertSee('property="og:image:height" content="630"', false)
            ->assertSee('name="twitter:card" content="summary_large_image"', false);
    }

    public function test_place_share_card_shows_the_place(): void
    {
        $place = Place::where('name', 'صيدلية الشفاء')->firstOrFail();

        $this->get('/p/'.$place->slug)
            ->assertOk()
            ->assertSee('property="og:title" content="'.$place->name.'"', false)
            ->assertSee('property="og:url" content="'.route('place', $place->slug).'"', false)
            ->assertSee('property="og:image" content="'.asset('images/og-cover.png').'"', false);
    }

    public function test_place_share_card_uses_its_own_photo_when_it_has_one(): void
    {
        $place = Place::where('name', 'صيدلية الشفاء')->firstOrFail();
        $place->photos()->create(['path' => 'places/test.jpg', 'sort_order' => 0]);

        $this->get('/p/'.$place->slug)
            ->assertOk()
            ->assertSee('property="og:image" content="'.asset('storage/places/test.jpg').'"', false)
            ->assertDontSee('property="og:image:width"', false);
    }
}
