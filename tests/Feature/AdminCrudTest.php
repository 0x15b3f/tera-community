<?php

namespace Tests\Feature;

use App\Livewire\Admin\Categories;
use App\Livewire\Admin\Martyrs;
use App\Livewire\Admin\Places;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->actingAs(User::where('is_admin', true)->firstOrFail());
    }

    public function test_admin_can_create_a_place_with_tags_and_hours(): void
    {
        $category = Category::where('slug', 'restaurants')->firstOrFail();

        Livewire::test(Places::class)
            ->call('create')
            ->set('form.name', 'كشري أبو طارق')
            ->set('form.category_id', (string) $category->id)
            ->set('form.tagline', 'كشري وطواجن')
            ->set('form.phone', '01011112222')
            ->set('form.rating', 4.2)
            ->set('tagsText', 'كشري، طواجن')
            ->set('closedFriday', true)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('places', ['name' => 'كشري أبو طارق', 'category_id' => $category->id]);

        $place = \App\Models\Place::where('name', 'كشري أبو طارق')->firstOrFail();
        $this->assertSame(2, $place->tags()->count());
        $this->assertSame(7, $place->hours()->count());
        $this->assertTrue($place->hours()->where('day_of_week', 5)->first()->is_closed);
    }

    public function test_place_requires_a_name(): void
    {
        Livewire::test(Places::class)
            ->call('create')
            ->set('form.name', '')
            ->call('save')
            ->assertHasErrors(['form.name']);
    }

    public function test_admin_can_toggle_and_delete_a_place(): void
    {
        $place = \App\Models\Place::firstOrFail();

        Livewire::test(Places::class)->call('toggle', $place->id);
        $this->assertFalse($place->fresh()->is_active);

        Livewire::test(Places::class)->call('delete', $place->id);
        $this->assertNull($place->fresh());
    }

    public function test_admin_can_add_a_category(): void
    {
        Livewire::test(Categories::class)
            ->set('name', 'حلاقين')
            ->set('icon', 'i-users')
            ->set('theme', 't-blue')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('categories', ['name' => 'حلاقين']);
    }

    public function test_admin_can_add_a_martyr(): void
    {
        Livewire::test(Martyrs::class)
            ->set('name', 'اسم تجريبي')
            ->set('affiliation', 'قوات مسلحة')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('martyrs', ['name' => 'اسم تجريبي']);
    }

    public function test_martyr_long_note_and_free_text_year_save_and_overlong_shows_error(): void
    {
        Livewire::test(Martyrs::class)
            ->set('name', 'اسم تجريبي')
            ->set('year', '5 أغسطس 2012')
            ->set('note', str_repeat('ن', 1500))
            ->call('save')
            ->assertHasNoErrors();

        Livewire::test(Martyrs::class)
            ->set('name', 'اسم تاني')
            ->set('note', str_repeat('ن', 3500))
            ->call('save')
            ->assertHasErrors(['note']);
    }

    public function test_place_location_from_maps_link(): void
    {
        $c = Livewire::test(\App\Livewire\Admin\Places::class)->call('create')
            ->set('mapsLink', 'https://www.google.com/maps/place/x/@31.090873,31.246981,17z')
            ->call('applyMapsLink');
        $c->assertSet('form.lat', '31.090873')->assertSet('form.lng', '31.246981');
        $c->set('mapsLink', 'كلام')->call('applyMapsLink')->assertSet('mapsOk', false);
    }

    public function test_place_location_is_optional_but_must_be_a_pair(): void
    {
        $category = Category::where('slug', 'restaurants')->firstOrFail();
        $c = Livewire::test(Places::class)->call('create')->assertSet('form.lat', '')
            ->set('form.name', 'مكان بدون نقطة')->set('form.category_id', $category->id)
            ->set('form.phone', '01000000000')->set('form.lat', '31.1');
        $c->call('save')->assertHasErrors(['form.lng']);
        $c->set('form.lat', '')->call('save')->assertHasNoErrors();
        $p = \App\Models\Place::where('name', 'مكان بدون نقطة')->firstOrFail();
        $this->assertNull($p->lat);
        $this->assertNull($p->lng);
    }
}
