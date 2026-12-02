<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Teacher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherCategoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_the_teachers_category_opens_the_teachers_page(): void
    {
        $this->get('/c/teachers')->assertRedirect('/teachers?type=private');
        $this->get('/c/centers')->assertRedirect('/teachers?type=center');
    }

    public function test_the_home_and_more_tiles_point_at_the_teachers_page(): void
    {
        $this->get('/')->assertOk()->assertSee('/teachers?type=private', false);
        $this->get('/more')->assertOk()->assertSee('/teachers?type=private', false);
    }

    public function test_the_teachers_page_lists_private_teachers_and_centres(): void
    {
        $private = Teacher::where('type', 'private')->where('is_active', true)->firstOrFail();
        $center = Teacher::where('type', 'center')->where('is_active', true)->firstOrFail();

        // No filter: both kinds are there.
        $this->get('/teachers')
            ->assertOk()
            ->assertSee($private->name)
            ->assertSee($center->name);

        // ?type=private from the «مدرسين» tile.
        $this->get('/teachers?type=private')
            ->assertOk()
            ->assertSee($private->name)
            ->assertDontSee($center->name);

        // ?type=center from the «سناتر» tile.
        $this->get('/teachers?type=center')
            ->assertOk()
            ->assertSee($center->name)
            ->assertDontSee($private->name);
    }

    public function test_a_junk_type_parameter_falls_back_to_everything(): void
    {
        $teacher = Teacher::where('is_active', true)->firstOrFail();

        $this->get('/teachers?type=whatever')->assertOk()->assertSee($teacher->name);
    }

    public function test_a_place_category_still_opens_its_own_page(): void
    {
        $restaurants = Category::where('slug', 'restaurants')->firstOrFail();

        $this->get('/c/'.$restaurants->slug)->assertOk()->assertSee($restaurants->name);
    }
}
