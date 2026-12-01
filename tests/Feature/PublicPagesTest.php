<?php

namespace Tests\Feature;

use App\Models\Place;
use App\Models\Teacher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_static_pages_render(): void
    {
        $routes = ['/', '/search', '/nearby', '/offers', '/community', '/about',
            '/martyrs', '/teachers', '/drivers', '/more', '/contact',
            '/eservices', '/mobile', '/attara', '/ads', '/facebook'];

        foreach ($routes as $route) {
            $this->get($route)->assertOk();
        }
    }

    public function test_facebook_page_lists_configured_pages(): void
    {
        $this->get('/facebook')->assertOk()
            ->assertSee('TiraOfficial', false)
            ->assertSee('Akhbar.Tira', false);
    }

    public function test_home_shows_categories_and_nearest_places(): void
    {
        $nearest = \App\Models\Place::withDistance(
            Place::active()->with(['category', 'hours', 'tags'])->get(),
            (float) setting('site.village_lat'),
            (float) setting('site.village_lng')
        )->first();

        $this->get('/')
            ->assertOk()
            ->assertSee('كل خدمات قريتك')
            ->assertSee('مطاعم')
            ->assertSee($nearest->name);
    }

    public function test_category_page_lists_its_places(): void
    {
        $this->get('/c/restaurants')
            ->assertOk()
            ->assertSee('مطعم البركة')
            ->assertDontSee('صيدلية الشفاء');
    }

    public function test_place_page_renders(): void
    {
        $place = Place::where('name', 'عيادة د. أحمد سمير')->firstOrFail();

        $this->get('/p/'.$place->slug)
            ->assertOk()
            ->assertSee($place->name)
            ->assertSee('مواعيد العمل');
    }

    public function test_place_page_has_whatsapp_with_a_message_and_a_share_button(): void
    {
        $place = Place::where('name', 'صيدلية الشفاء')->firstOrFail();
        $digits = preg_replace('/\D+/', '', (string) $place->phone);
        $wa = 'https://wa.me/20'.substr($digits, 1);

        $this->get('/p/'.$place->slug)
            ->assertOk()
            ->assertSee($wa, false)
            ->assertSee('?text=', false)
            ->assertSee('data-share', false)
            ->assertSee('data-share-url="'.route('place', $place->slug).'?s=', false)
            // The share button is a real link to a WhatsApp share URL, so it
            // still works when the share script is missing or blocked.
            ->assertSee('href="https://wa.me/?text=', false)
            ->assertSee('شارك');
    }

    public function test_top_bar_share_button_shares_the_app_not_the_place(): void
    {
        $place = Place::where('name', 'صيدلية الشفاء')->firstOrFail();

        $this->get('/p/'.$place->slug)
            ->assertOk()
            // The top-bar icon shares the app: home URL, and a message that
            // invites people to install it, while the place keeps its own.
            ->assertSee('data-share-url="'.route('home').'?s=', false)
            ->assertSee('شارك تطبيق', false)
            ->assertSee('data-share-url="'.route('place', $place->slug).'?s=', false);
    }

    public function test_share_text_carries_the_name_the_tagline_and_the_address(): void
    {
        $place = Place::where('name', 'صيدلية الشفاء')->firstOrFail();

        $this->get('/p/'.$place->slug)
            ->assertOk()
            // One line: name — tagline, then the place on its own line with a
            // pin, then the link last so the preview card sits under it.
            ->assertSee('data-share-text="'.$place->name.' — ', false)
            ->assertSee('📍 '.$place->address, false)
            ->assertSee('href="https://wa.me/?text=', false);
    }

    public function test_share_text_adds_the_village_when_the_address_has_none(): void
    {
        $place = Place::where('name', 'صيدلية الشفاء')->firstOrFail();
        $place->update(['address' => 'شارع السوق']);

        $this->get('/p/'.$place->slug)
            ->assertOk()
            ->assertSee('📍 شارع السوق، تيره', false);
    }

    public function test_share_text_has_no_address_line_when_there_is_no_address(): void
    {
        $place = Place::where('name', 'صيدلية الشفاء')->firstOrFail();
        $place->update(['address' => null]);

        $this->get('/p/'.$place->slug)
            ->assertOk()
            ->assertDontSee('📍', false);
    }

    public function test_shared_links_get_their_own_code_while_the_canonical_stays_clean(): void
    {
        $place = Place::where('name', 'صيدلية الشفاء')->firstOrFail();

        // The page still renders with a code in the query string, the shared
        // link carries one, and the canonical/og:url stay clean so the preview
        // metadata describes the real page.
        $this->get('/p/'.$place->slug.'?s=abc12')
            ->assertOk()
            ->assertSee('data-share-url="'.route('place', $place->slug).'?s=', false)
            ->assertSee('rel="canonical" href="'.route('place', $place->slug).'"', false)
            ->assertSee('property="og:url" content="'.route('place', $place->slug).'"', false);
    }

    public function test_app_share_link_gets_its_own_code_too(): void
    {
        $place = Place::where('name', 'صيدلية الشفاء')->firstOrFail();

        $this->get('/p/'.$place->slug)
            ->assertOk()
            ->assertSee('data-share-url="'.route('home').'?s=', false)
            ->assertSee('aria-label="شارك تطبيق', false);
    }

    public function test_place_without_a_number_hides_call_and_whatsapp_but_keeps_share(): void
    {
        $place = Place::firstOrFail();
        $place->update(['phone' => null, 'whatsapp' => null]);

        $this->get('/p/'.$place->slug)
            ->assertOk()
            ->assertDontSee('wa.me/20', false)
            ->assertDontSee('tel:', false)
            ->assertSee('https://wa.me/?text=', false)
            ->assertSee('شارك');
    }

    public function test_teacher_page_renders(): void
    {
        $teacher = Teacher::where('type', 'center')->firstOrFail();

        $this->get('/t/'.$teacher->slug)->assertOk()->assertSee($teacher->name);
    }

    public function test_inactive_place_is_not_public(): void
    {
        $place = Place::firstOrFail();
        $place->update(['is_active' => false]);

        $this->get('/p/'.$place->slug)->assertNotFound();
    }

    public function test_places_without_coordinates_do_not_break_public_pages(): void
    {
        Place::query()->update(['lat' => null, 'lng' => null]);
        Teacher::query()->update(['lat' => null, 'lng' => null]);
        $place = Place::firstOrFail();

        foreach (['/', '/nearby', '/search?q=a', '/p/'.$place->slug] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/p/'.$place->slug)->assertDontSee('google.com/maps');
        $this->get('/nearby')->assertDontSee('google.com/maps');
        $t = Teacher::first();
        if ($t) {
            $this->get('/t/'.$t->slug)->assertOk()->assertDontSee('google.com/maps');
        }
        \Livewire\Livewire::test(\App\Livewire\NearbyPage::class)->call('useLocation', 31.09, 31.24)->assertSee($place->name);
    }
}
