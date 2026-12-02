<?php

namespace Tests\Feature;

use App\Models\Place;
use App\Models\User;
use App\Support\QrCode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QrCardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function admin(): User
    {
        return User::where('is_admin', true)->firstOrFail();
    }

    private function place(): Place
    {
        return Place::where('is_active', true)
            ->where('status', Place::STATUS_APPROVED)
            ->firstOrFail();
    }

    public function test_the_encoder_builds_a_square_matrix_with_finder_patterns(): void
    {
        $url = 'https://example.test/p/some-place';
        $matrix = QrCode::encode($url, 'M');
        $size = count($matrix);

        $this->assertSame(QrCode::size(QrCode::pickVersion(strlen($url), 'M')), $size);
        $this->assertSame($size % 4, 1);
        foreach ($matrix as $row) {
            $this->assertCount($size, $row);
        }

        // Top-left finder: dark ring, light ring, 3x3 dark core.
        $this->assertTrue($matrix[0][0]);
        $this->assertFalse($matrix[1][1]);
        $this->assertTrue($matrix[2][2]);
        $this->assertTrue($matrix[3][3]);

        // Timing pattern runs between the finders on row 6.
        $this->assertTrue($matrix[6][8]);
        $this->assertFalse($matrix[6][9]);
    }

    public function test_more_text_picks_a_bigger_version_and_too_much_is_refused(): void
    {
        $this->assertGreaterThan(QrCode::pickVersion(20, 'M'), QrCode::pickVersion(200, 'M'));
        $this->assertGreaterThan(QrCode::pickVersion(40, 'L'), QrCode::pickVersion(40, 'H'));

        $this->expectException(\InvalidArgumentException::class);
        QrCode::encode(str_repeat('a', 800), 'H');
    }

    public function test_the_svg_and_png_renders_are_well_formed(): void
    {
        $svg = QrCode::svg('https://example.test/p/x');
        $this->assertStringStartsWith('<svg', $svg);
        $this->assertStringContainsString('</svg>', $svg);
        $this->assertStringContainsString('shape-rendering="crispEdges"', $svg);

        if (extension_loaded('gd')) {
            $png = QrCode::png('https://example.test/p/x', 8);
            $this->assertSame("\x89PNG", substr($png, 0, 4));
        }
    }

    public function test_guests_and_non_admins_cannot_open_the_qr_pages(): void
    {
        $place = $this->place();

        $this->get('/admin/qr')->assertRedirect(route('login'));
        $this->get(route('admin.qr.card', $place))->assertRedirect(route('login'));
        $this->get(route('admin.qr.png', $place))->assertRedirect(route('login'));

        $user = User::factory()->create();
        $this->actingAs($user)->get('/admin/qr')->assertForbidden();
        $this->actingAs($user)->get(route('admin.qr.card', $place))->assertForbidden();
        $this->actingAs($user)->get(route('admin.qr.png', $place))->assertForbidden();
        $this->actingAs($user)->get(route('admin.qr.svg', $place))->assertForbidden();
    }

    public function test_the_admin_sees_every_place_with_a_card_button(): void
    {
        $place = $this->place();

        $this->actingAs($this->admin())->get('/admin/qr')
            ->assertOk()
            ->assertSee('كروت QR')
            ->assertSee($place->name)
            ->assertSee(route('admin.qr.card', $place), false);
    }

    public function test_the_card_page_carries_the_place_name_and_a_qr(): void
    {
        $place = $this->place();

        $this->actingAs($this->admin())->get(route('admin.qr.card', $place))
            ->assertOk()
            ->assertSee($place->name)
            ->assertSee($place->slug)
            ->assertSee('shape-rendering="crispEdges"', false)
            ->assertSee('s-a4', false)
            ->assertSee('t-classic', false)
            ->assertSee('noindex', false);
    }

    public function test_the_card_switches_template_and_size(): void
    {
        $place = $this->place();

        $this->actingAs($this->admin())
            ->get(route('admin.qr.card', ['place' => $place, 't' => 'dark', 's' => 'sticker']))
            ->assertOk()
            ->assertSee('s-sticker', false)
            ->assertSee('t-dark', false)
            ->assertSee('size:85mm 55mm', false);
    }

    public function test_junk_parameters_fall_back_to_the_default_card(): void
    {
        $place = $this->place();

        $this->actingAs($this->admin())
            ->get(route('admin.qr.card', ['place' => $place, 't' => '"><script>', 's' => 'huge']))
            ->assertOk()
            ->assertSee('t-classic', false)
            ->assertSee('s-a4', false)
            ->assertDontSee('<script>alert', false);
    }

    public function test_the_png_and_svg_downloads_return_files(): void
    {
        $place = $this->place();

        $png = $this->actingAs($this->admin())->get(route('admin.qr.png', $place));
        $png->assertOk();
        $this->assertStringStartsWith('attachment;', $png->headers->get('content-disposition'));

        if (extension_loaded('gd')) {
            $this->assertSame("\x89PNG", substr($png->getContent(), 0, 4));
        }

        $svg = $this->actingAs($this->admin())->get(route('admin.qr.svg', $place));
        $svg->assertOk();
        $this->assertStringContainsString('svg', (string) $svg->headers->get('content-type'));
        $this->assertStringStartsWith('<svg', $svg->getContent());
    }

    public function test_every_template_file_is_discovered_and_renders_in_both_sizes(): void
    {
        $files = glob(resource_path('views/qr-templates/*.blade.php'));
        $ids = \App\Support\QrTemplates::ids();
        $this->assertGreaterThanOrEqual(6, count($ids));
        $this->assertCount(count($files), $ids);

        $place = $this->place();
        foreach ($ids as $id) {
            foreach (['a4', 'sticker'] as $size) {
                $this->actingAs($this->admin())
                    ->get(route('admin.qr.card', ['place' => $place, 't' => $id, 's' => $size]))
                    ->assertOk()
                    ->assertSee('t-'.$id, false)
                    ->assertSee($place->name);
            }
        }
    }

    public function test_every_template_keeps_the_code_dark_on_white(): void
    {
        foreach (\App\Support\QrTemplates::all() as $id => $t) {
            $hex = ltrim($t['vars']['qr-ink'], '#');
            $this->assertSame(6, strlen($hex), $id);
            [$r, $g, $b] = [hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2))];
            $lum = (0.2126 * $r + 0.7152 * $g + 0.0722 * $b) / 255;
            $this->assertLessThan(0.3, $lum, "$id QR ink too light");
        }
    }

    public function test_the_picker_lists_every_template(): void
    {
        $page = $this->actingAs($this->admin())->get('/admin/qr')->assertOk();
        foreach (\App\Support\QrTemplates::all() as $t) {
            $page->assertSee($t['label']);
        }
    }

    public function test_teachers_drivers_and_offers_get_cards_with_the_right_public_url(): void
    {
        $admin = $this->admin();
        $teacher = \App\Models\Teacher::where('is_active', true)->firstOrFail();
        $driver = \App\Models\Driver::where('is_active', true)->firstOrFail();

        $this->actingAs($admin)->get(route('admin.qr.item', ['teacher', $teacher->slug]))
            ->assertOk()->assertSee($teacher->name)->assertSee(parse_url(route('teacher', $teacher->slug), PHP_URL_PATH), false)
            ->assertSee('shape-rendering="crispEdges"', false);

        $this->actingAs($admin)->get(route('admin.qr.item', ['driver', $driver->getKey(), 't' => 'bold', 's' => 'sticker']))
            ->assertOk()->assertSee($driver->name)->assertSee('t-bold', false)->assertSee('/order/'.$driver->getKey(), false);

        $this->actingAs($admin)->get(route('admin.qr.item.png', ['driver', $driver->getKey()]))
            ->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->actingAs($admin)->get(route('admin.qr.item.svg', ['teacher', $teacher->slug]))
            ->assertOk()->assertSee('<svg', false);
    }

    public function test_an_offer_card_points_at_its_place_or_the_offers_page(): void
    {
        $offer = \App\Models\Offer::with('place')->firstOrFail();
        $item = \App\Support\QrSubjects::find('offer', (string) $offer->getKey());
        $this->assertSame($offer->place ? route('place', $offer->place->slug) : route('offers'), $item->url);
        $this->actingAs($this->admin())->get(route('admin.qr.item', ['offer', $offer->getKey()]))
            ->assertOk()->assertSee($offer->title);
    }

    public function test_unknown_types_and_missing_records_are_404(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->get('/admin/qr/item/martian/1')->assertNotFound();
        $this->actingAs($admin)->get('/admin/qr/item/driver/999999')->assertNotFound();
        $this->actingAs($admin)->get('/admin/qr/item/teacher/no-such-slug')->assertNotFound();
    }

    public function test_item_cards_need_an_admin(): void
    {
        $driver = \App\Models\Driver::firstOrFail();
        $this->get(route('admin.qr.item', ['driver', $driver->getKey()]))->assertRedirect();
    }

    public function test_the_qr_page_has_a_tab_for_each_type(): void
    {
        $admin = $this->admin();
        $teacher = \App\Models\Teacher::where('is_active', true)->firstOrFail();
        $driver = \App\Models\Driver::where('is_active', true)->firstOrFail();

        $this->actingAs($admin)->get('/admin/qr')->assertOk()->assertSee('المدرسين والسناتر')->assertSee('السواقين');
        $this->actingAs($admin)->get('/admin/qr?type=teacher')->assertOk()->assertSee($teacher->name)
            ->assertSee(route('admin.qr.item', ['teacher', $teacher->slug, 't' => 'classic']), false);
        $this->actingAs($admin)->get('/admin/qr?type=driver')->assertOk()->assertSee($driver->name);

        \Livewire\Livewire::actingAs($admin)->test(\App\Livewire\Admin\QrCodes::class)
            ->call('pickType', 'driver')->assertSee($driver->name)
            ->call('pickType', 'nonsense')->assertSet('type', 'driver');
    }

    public function test_every_template_renders_for_every_type(): void
    {
        $admin = $this->admin();
        $ids = array_keys(\App\Support\QrTemplates::all());
        foreach (array_keys(\App\Support\QrSubjects::types()) as $type) {
            $item = \App\Support\QrSubjects::list($type)[0] ?? null;
            if (! $item) { continue; }
            foreach ($ids as $id) {
                $this->actingAs($admin)->get(route('admin.qr.item', [$type, $item->key, 't' => $id]))->assertOk()->assertSee($item->name);
            }
        }
    }

    public function test_an_old_template_that_still_reads_place_keeps_working(): void
    {
        $file = resource_path('views/qr-templates/zz-legacy.blade.php');
        file_put_contents($file, "{{-- qr-template: {\"label\":\"Old\"} --}}\n<div class=\"cmain\"><h1 class=\"cname\">{{ \$place->name }}</h1>@if (\$place->category)<span>{{ \$place->category->name }}</span>@endif</div>\n");
        try {
            $place = $this->place();
            $this->actingAs($this->admin())->get(route('admin.qr.card', ['place' => $place, 't' => 'zz-legacy']))
                ->assertOk()->assertSee($place->name);
            $driver = \App\Models\Driver::firstOrFail();
            $this->actingAs($this->admin())->get(route('admin.qr.item', ['driver', $driver->getKey(), 't' => 'zz-legacy']))
                ->assertOk()->assertSee($driver->name);
        } finally {
            @unlink($file);
        }
    }

    public function test_empty_states_follow_the_search_and_category_and_teacher_chips_open_the_teacher_tab(): void
    {
        $admin = $this->admin();
        $lw = \Livewire\Livewire::actingAs($admin)->test(\App\Livewire\Admin\QrCodes::class);
        $lw->assertSee($this->place()->name)
            ->set('category', 'transport')->assertSee('· '.\App\Models\Category::where('slug', 'transport')->value('name'))
            ->set('search', 'zzzxxqq')->assertSee('مفيش نتايج للبحث')
            ->set('search', '')->set('category', 'ads')->assertDontSee('مفيش');
        // A category with no places says so by name.
        $empty = \App\Models\Category::create(['name' => 'تصنيف فاضي', 'slug' => 'empty-cat', 'icon' => 'pin', 'is_active' => true, 'sort_order' => 99]);
        $lw->set('category', 'empty-cat')->assertSee('مفيش أماكن في تصنيف «تصنيف فاضي»');
        // The teachers / centers chips jump to the teacher tab instead of an empty list.
        $teacher = \App\Models\Teacher::where('is_active', true)->firstOrFail();
        $lw->call('pickCategory', 'teachers')->assertSet('type', 'teacher')->assertSee($teacher->name);
        // "All" lists every place again.
        $lw->call('pickType', 'place')->set('category', '')->assertSee($this->place()->name);
    }
}
