<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_non_admin_gets_forbidden(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_admin_screens_render(): void
    {
        $admin = User::where('is_admin', true)->firstOrFail();

        $routes = ['/admin', '/admin/places', '/admin/categories', '/admin/teachers',
            '/admin/offers', '/admin/posts', '/admin/martyrs', '/admin/drivers',
            '/admin/about', '/admin/messages', '/admin/settings'];

        foreach ($routes as $route) {
            $this->actingAs($admin)->get($route)->assertOk();
        }
    }
}
