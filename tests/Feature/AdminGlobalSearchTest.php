<?php

namespace Tests\Feature;

use App\Livewire\Admin\GlobalSearch;
use App\Livewire\Admin\Teachers;
use App\Models\Driver;
use App\Models\Place;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminGlobalSearchTest extends TestCase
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

    public function test_every_admin_page_carries_the_search_box(): void
    {
        foreach (['/admin', '/admin/teachers', '/admin/qr', '/admin/places'] as $url) {
            $this->actingAs($this->admin())->get($url)->assertOk()->assertSee('ابحث في كل حاجة', false);
        }
    }

    public function test_search_finds_teachers_drivers_and_places_with_qr_links(): void
    {
        $teacher = Teacher::firstOrFail();
        $driver = Driver::firstOrFail();
        $place = Place::where('is_active', true)->where('status', Place::STATUS_APPROVED)->firstOrFail();

        Livewire::actingAs($this->admin())->test(GlobalSearch::class)
            ->set('q', $teacher->name)->assertSee($teacher->name)->assertSee(route('admin.qr.item', ['teacher', $teacher->slug]), false)
            ->set('q', $driver->name)->assertSee($driver->name)->assertSee(route('admin.qr.item', ['driver', $driver->getKey()]), false)
            ->set('q', $place->name)->assertSee($place->name)->assertSee(route('admin.qr.card', $place), false)
            ->set('q', 'zzzxxqqnothing')->assertSee('مفيش نتايج')
            ->set('q', 'ا')->assertSee('حرفين');
    }

    public function test_hidden_teachers_show_up_in_search_but_without_a_qr_link(): void
    {
        $teacher = Teacher::firstOrFail();
        $teacher->update(['is_active' => false]);

        Livewire::actingAs($this->admin())->test(GlobalSearch::class)
            ->set('q', $teacher->name)->assertSee($teacher->name)->assertSee('مخفي')
            ->assertDontSee(route('admin.qr.item', ['teacher', $teacher->slug]), false);
    }

    public function test_the_search_component_refuses_non_admins(): void
    {
        $user = User::factory()->create(['is_admin' => false]);
        Livewire::actingAs($user)->test(GlobalSearch::class)->assertForbidden();
    }

    public function test_the_teachers_admin_list_can_be_searched(): void
    {
        $all = Teacher::orderBy('id')->get();
        $first = $all->first();
        $other = $all->firstWhere('id', '!=', $first->id);

        Livewire::actingAs($this->admin())->test(Teachers::class)
            ->assertSee($first->name)->assertSee($other->name)
            ->set('search', $first->name)->assertSee($first->name)->assertDontSee($other->name);
    }
}
