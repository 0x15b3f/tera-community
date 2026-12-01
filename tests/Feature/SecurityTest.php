<?php

namespace Tests\Feature;

use App\Livewire\AddPlace;
use App\Livewire\Admin\Login;
use App\Livewire\Admin\Posts;
use App\Livewire\PlacePage;
use App\Models\Category;
use App\Models\Place;
use App\Models\User;
use App\Support\MapsLink;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        // Rate limiter state lives in the cache; keep tests independent.
        Cache::flush();
    }

    public function test_security_headers_are_on_every_page(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), payment=(), geolocation=(self)');
    }

    public function test_guests_are_sent_to_the_login_page(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
        $this->get('/admin/settings')->assertRedirect(route('login'));
        $this->get('/admin/reports')->assertRedirect(route('login'));
    }

    public function test_a_signed_in_non_admin_is_refused(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin')->assertForbidden();
        $this->actingAs($user)->get('/admin/settings')->assertForbidden();
    }

    public function test_admin_login_locks_after_five_wrong_tries(): void
    {
        $admin = User::where('is_admin', true)->firstOrFail();

        for ($i = 0; $i < 5; $i++) {
            Livewire::test(Login::class)
                ->set('email', $admin->email)
                ->set('password', 'definitely-wrong')
                ->call('login')
                ->assertHasErrors('email');
        }

        // Even the right password is refused while the lock is on.
        Livewire::test(Login::class)
            ->set('email', $admin->email)
            ->set('password', 'tera-admin')
            ->call('login')
            ->assertHasErrors('email');

        $this->assertGuest();
    }

    public function test_add_place_is_rate_limited_per_visitor(): void
    {
        $category = Category::active()->firstOrFail();

        $form = fn () => Livewire::test(AddPlace::class)
            ->set('name', 'مكان تجربة')
            ->set('category_id', (string) $category->id)
            ->set('phone', '01012345678')
            ->set('submitter_name', 'اسم تجربة')
            ->set('submitter_phone', '01012345678');

        for ($i = 0; $i < 5; $i++) {
            $form()->call('submit')->assertHasNoErrors();
        }

        $form()->call('submit')->assertHasErrors('name');
        $this->assertSame(5, Place::where('name', 'مكان تجربة')->count());
    }

    public function test_add_place_honeypot_stores_nothing(): void
    {
        $category = Category::active()->firstOrFail();

        Livewire::test(AddPlace::class)
            ->set('name', 'سبام بوت')
            ->set('category_id', (string) $category->id)
            ->set('phone', '01012345678')
            ->set('submitter_name', 'بوت')
            ->set('submitter_phone', '01012345678')
            ->set('website', 'http://spam.example')
            ->call('submit')
            ->assertSet('sent', true);

        $this->assertSame(0, Place::where('name', 'سبام بوت')->count());
    }

    public function test_place_report_honeypot_stores_nothing(): void
    {
        $place = Place::where('name', 'صيدلية الشفاء')->firstOrFail();

        Livewire::test(PlacePage::class, ['place' => $place])
            ->set('showReport', true)
            ->set('reportReason', array_key_first(\App\Models\PlaceReport::REASONS))
            ->set('website', 'http://spam.example')
            ->call('submitReport')
            ->assertSet('reportSent', true);

        $this->assertSame(0, $place->reports()->count());
    }

    public function test_a_short_map_link_only_fetches_google_hosts(): void
    {
        Http::fake();

        // A maps host hidden behind an internal address: nothing is fetched.
        $this->assertNull(MapsLink::expand('http://169.254.169.254/latest/meta-data/ maps.app.goo.gl'));
        $this->assertNull(MapsLink::expand('https://evil.example/maps.app.goo.gl'));
        $this->assertNull(MapsLink::expand('file:///etc/passwd'));

        Http::assertNothingSent();
    }

    public function test_a_short_map_link_cannot_be_redirected_to_an_internal_host(): void
    {
        Http::fake([
            'goo.gl/*' => Http::response('', 302, ['Location' => 'http://127.0.0.1/secret']),
            '*' => Http::response('internal', 200),
        ]);

        $this->assertNull(MapsLink::expand('https://goo.gl/maps/abc123'));

        Http::assertNotSent(fn ($request) => str_contains($request->url(), '127.0.0.1'));
    }

    public function test_a_short_map_link_from_google_is_followed(): void
    {
        Http::fake([
            'maps.app.goo.gl/*' => Http::response('', 302, [
                'Location' => 'https://www.google.com/maps/place/x/@30.04,31.23,17z',
            ]),
        ]);

        $this->assertSame(
            'https://www.google.com/maps/place/x/@30.04,31.23,17z',
            MapsLink::expand('https://maps.app.goo.gl/abc123')
        );
    }

    public function test_is_admin_cannot_be_mass_assigned(): void
    {
        $user = User::create([
            'name' => 'متسلل',
            'email' => 'intruder@example.com',
            'password' => 'secret-password',
            'is_admin' => true,
        ]);

        $this->assertFalse($user->fresh()->isAdmin());
    }

    public function test_place_names_are_escaped_on_the_page(): void
    {
        $place = Place::where('name', 'صيدلية الشفاء')->firstOrFail();
        $place->update(['name' => '<script>alert(1)</script>']);

        $this->get('/p/'.$place->slug)
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }

    public function test_post_uploads_only_accept_real_images(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $this->actingAs(User::where('is_admin', true)->firstOrFail());

        Livewire::test(Posts::class)
            ->set('title', 'خبر تجربة')
            ->set('author', 'إسماعيل')
            ->set('kind', 'news')
            ->set('body', 'نص الخبر للتجربة')
            ->set('image', UploadedFile::fake()->create('shell.php', 20, 'application/x-php'))
            ->call('save')
            ->assertHasErrors('image');
    }

    /**
     * The /admin routes sit behind middleware, but Livewire updates arrive on
     * /livewire/update, which no route middleware covers. A signed in
     * non-admin could replay an admin component through that endpoint, so
     * every admin component refuses strangers on its own.
     */
    public function test_admin_components_refuse_a_non_admin_on_the_livewire_endpoint(): void
    {
        $admin = User::where('is_admin', true)->firstOrFail();

        $html = $this->actingAs($admin)->get('/admin/posts')->getContent();
        preg_match('/wire:snapshot="([^"]+)"/', $html, $m);
        $this->assertNotEmpty($m[1] ?? null, 'no snapshot on the admin page');

        $snapshot = html_entity_decode($m[1], ENT_QUOTES);

        $this->actingAs(User::factory()->create());
        $this->withoutMiddleware(VerifyCsrfToken::class);

        $this->withHeaders(['X-Livewire' => 'true'])
            ->postJson('/livewire/update', [
                'components' => [[
                    'snapshot' => $snapshot,
                    'updates' => [],
                    'calls' => [],
                ]],
            ])
            ->assertForbidden();
    }

    public function test_every_admin_component_carries_the_guard(): void
    {
        $files = glob(app_path('Livewire/Admin/*.php'));
        $this->assertGreaterThan(5, count($files));

        foreach ($files as $file) {
            if (basename($file) === 'Login.php') {
                continue;
            }

            $this->assertStringContainsString(
                'use RequiresAdmin;',
                file_get_contents($file),
                basename($file).' has no admin guard'
            );
        }
    }

    public function test_the_seeder_has_no_built_in_password(): void
    {
        $src = file_get_contents(database_path('seeders/AdminUserSeeder.php'));

        $this->assertStringNotContainsString("'tera-admin'", $src);
        $this->assertStringContainsString("env('ADMIN_PASSWORD', '')", $src);
        $this->assertStringContainsString('Str::password(20', $src);
    }
}
