<?php

namespace Tests\Feature;

use App\Livewire\AddPlace;
use App\Livewire\Admin\Places;
use App\Models\Category;
use App\Models\Place;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PlaceSubmissionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_an_owner_can_submit_a_place_and_it_waits_for_approval(): void
    {
        $category = Category::where('slug', 'restaurants')->firstOrFail();

        Livewire::test(AddPlace::class)
            ->set('name', 'كافيه النخلة')
            ->set('category_id', (string) $category->id)
            ->set('tagline', 'قهوة وشيشة')
            ->set('phone', '01099887766')
            ->set('address', 'شارع السوق — تيره')
            ->set('submitter_name', 'محمود عبد الله')
            ->set('submitter_phone', '01011223344')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('sent', true);

        $place = Place::where('name', 'كافيه النخلة')->firstOrFail();

        $this->assertSame(Place::STATUS_PENDING, $place->status);
        $this->assertFalse($place->is_active);
        $this->assertSame('محمود عبد الله', $place->submitter_name);

        // Pending places are nowhere on the public site.
        $this->get('/p/'.$place->slug)->assertNotFound();
        $this->get('/c/'.$category->slug)->assertDontSee('كافيه النخلة');
        $this->get('/')->assertDontSee('كافيه النخلة');
        $this->get('/search?q='.urlencode('النخلة'))->assertDontSee('كافيه النخلة');
    }

    public function test_a_submission_needs_a_type_a_number_and_the_owner(): void
    {
        Livewire::test(AddPlace::class)
            ->set('name', 'محل')
            ->set('submitter_name', 'م')
            ->call('submit')
            ->assertHasErrors(['category_id', 'phone', 'submitter_name', 'submitter_phone']);

        $this->assertSame(0, Place::where('status', Place::STATUS_PENDING)->count());
    }

    public function test_a_broken_maps_link_is_refused_and_an_empty_one_is_fine(): void
    {
        $category = Category::where('slug', 'restaurants')->firstOrFail();

        Livewire::test(AddPlace::class)
            ->set('name', 'محل بكارت')
            ->set('category_id', (string) $category->id)
            ->set('phone', '01099887766')
            ->set('mapsLink', 'ده مش لينك')
            ->set('submitter_name', 'محمود عبد الله')
            ->set('submitter_phone', '01011223344')
            ->call('submit')
            ->assertHasErrors('mapsLink');

        Livewire::test(AddPlace::class)
            ->set('name', 'محل من غير خريطة')
            ->set('category_id', (string) $category->id)
            ->set('phone', '01099887766')
            ->set('submitter_name', 'محمود عبد الله')
            ->set('submitter_phone', '01011223344')
            ->call('submit')
            ->assertHasNoErrors();

        $place = Place::where('name', 'محل من غير خريطة')->firstOrFail();
        $this->assertNull($place->lat);
        $this->assertNull($place->lng);
    }

    public function test_a_maps_link_on_a_submission_is_turned_into_coordinates(): void
    {
        $category = Category::where('slug', 'restaurants')->firstOrFail();

        Livewire::test(AddPlace::class)
            ->set('name', 'محل على الخريطة')
            ->set('category_id', (string) $category->id)
            ->set('phone', '01099887766')
            ->set('mapsLink', 'https://www.google.com/maps/@31.0908730,31.2469810,17z')
            ->set('submitter_name', 'محمود عبد الله')
            ->set('submitter_phone', '01011223344')
            ->call('submit')
            ->assertHasNoErrors();

        $place = Place::where('name', 'محل على الخريطة')->firstOrFail();
        $this->assertSame(31.090873, $place->lat);
        $this->assertSame(31.246981, $place->lng);
    }

    public function test_admin_approval_puts_the_place_on_the_site(): void
    {
        $this->actingAs(User::where('is_admin', true)->firstOrFail());

        $place = Place::create([
            'name' => 'ورشة النور',
            'category_id' => Category::where('slug', 'crafts')->firstOrFail()->id,
            'phone' => '01099887766',
            'status' => Place::STATUS_PENDING,
            'is_active' => false,
            'submitter_name' => 'صاحب الورشة',
            'submitter_phone' => '01011223344',
            'submitted_at' => now(),
        ]);

        Livewire::test(Places::class)->call('approve', $place->id);

        $place->refresh();
        $this->assertSame(Place::STATUS_APPROVED, $place->status);
        $this->assertTrue($place->is_active);

        $this->get('/p/'.$place->slug)->assertOk()->assertSee('ورشة النور');
    }

    public function test_admin_rejection_keeps_the_place_off_the_site(): void
    {
        $this->actingAs(User::where('is_admin', true)->firstOrFail());

        $place = Place::create([
            'name' => 'مكان مرفوض',
            'category_id' => Category::where('slug', 'crafts')->firstOrFail()->id,
            'phone' => '01099887766',
            'status' => Place::STATUS_PENDING,
            'is_active' => false,
        ]);

        Livewire::test(Places::class)->call('reject', $place->id);

        $place->refresh();
        $this->assertSame(Place::STATUS_REJECTED, $place->status);
        $this->assertFalse($place->is_active);
        $this->get('/p/'.$place->slug)->assertNotFound();
    }
}
