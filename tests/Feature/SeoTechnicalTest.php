<?php

namespace Tests\Feature;

use App\Models\Place;
use App\Models\Teacher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTechnicalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function jsonLd(string $html): array
    {
        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);
        $this->assertNotEmpty($m[1], 'no JSON-LD found');

        return array_map(fn ($j) => json_decode($j, true, 512, JSON_THROW_ON_ERROR), $m[1]);
    }

    private function types(array $doc): array
    {
        $nodes = $doc['@graph'] ?? [$doc];

        return array_map(fn ($n) => $n['@type'] ?? null, $nodes);
    }

    public function test_sitemap_is_valid_xml_with_absolute_urls_and_no_admin_pages(): void
    {
        config(['tera.index_directory' => true]);
        $res = $this->get('/sitemap.xml')->assertOk();
        $this->assertStringContainsString('application/xml', $res->headers->get('Content-Type'));
        $xml = simplexml_load_string($res->getContent());
        $this->assertNotFalse($xml);

        $locs = [];
        foreach ($xml->url as $u) {
            $locs[] = (string) $u->loc;
            $this->assertMatchesRegularExpression('#^https?://#', (string) $u->loc);
            if (isset($u->lastmod)) {
                $this->assertNotFalse(strtotime((string) $u->lastmod));
            }
        }
        $place = Place::active()->first();
        $teacher = Teacher::active()->first();
        $this->assertContains(url('/'), $locs);
        $this->assertContains(route('place', $place->slug), $locs);
        $this->assertContains(route('teacher', $teacher->slug), $locs);
        $this->assertContains(route('teachers'), $locs);
        $this->assertContains(route('offers'), $locs);
        $this->assertSame(count($locs), count(array_unique($locs)));
        foreach ($locs as $l) {
            $this->assertStringNotContainsString('/admin', $l);
            $this->assertStringNotContainsString('/search', $l);
            $this->assertStringNotContainsString('/order/', $l);
        }
    }

    public function test_directory_pages_stay_out_of_the_sitemap_while_noindex(): void
    {
        config(['tera.index_directory' => false]);
        $this->get('/sitemap.xml')->assertOk()->assertDontSee('/p/', false)->assertDontSee('/t/', false);
    }

    public function test_robots_txt_blocks_admin_and_points_to_the_sitemap(): void
    {
        $robots = file_get_contents(public_path('robots.txt'));
        $this->assertStringContainsString('Disallow: /admin', $robots);
        $this->assertMatchesRegularExpression('#^Sitemap: https?://\S+/sitemap\.xml$#m', $robots);
        $this->assertDoesNotMatchRegularExpression('#^Disallow:\s*/\s*$#m', $robots);
    }

    public function test_a_google_verification_html_file_is_not_blocked_by_htaccess(): void
    {
        $ht = file_get_contents(public_path('.htaccess'));
        preg_match('#RewriteRule \\\\\.\((.*?)\)\$ - \[F,L,NC\]#', $ht, $m);
        $this->assertNotEmpty($m, 'extension block rule not found');
        $this->assertDoesNotMatchRegularExpression('/\.('.$m[1].')$/i', 'google0123456789abcdef.html');
        // Existing files are served as-is: the front controller rule only fires when the file is missing.
        $this->assertStringContainsString('RewriteCond %{REQUEST_FILENAME} !-f', $ht);
    }

    public function test_place_page_has_arabic_meta_social_tags_and_structured_data(): void
    {
        config(['tera.index_directory' => true]);
        $place = Place::active()->with('category')->first();
        $res = $this->get(route('place', $place->slug))->assertOk()
            ->assertSee('<html lang="ar" dir="rtl">', false)
            ->assertSee('rel="canonical" href="'.route('place', $place->slug).'"', false)
            ->assertSee('property="og:title"', false)
            ->assertSee('name="twitter:card"', false)
            ->assertSee('name="description"', false)
            ->assertSee('content="index, follow', false);
        $docs = $this->jsonLd($res->getContent());
        $types = $this->types($docs[0]);
        $this->assertContains('LocalBusiness', $types);
        $this->assertContains('BreadcrumbList', $types);
        $this->assertStringContainsString('تيره', $res->getContent());
    }

    public function test_teacher_page_has_person_or_organization_schema_and_breadcrumbs(): void
    {
        config(['tera.index_directory' => true]);
        foreach (['private' => 'Person', 'center' => 'EducationalOrganization'] as $type => $schemaType) {
            $teacher = Teacher::active()->where('type', $type)->first();
            if (! $teacher) { continue; }
            $res = $this->get(route('teacher', $teacher->slug))->assertOk()
                ->assertSee('rel="canonical" href="'.route('teacher', $teacher->slug).'"', false)
                ->assertSee('property="og:title"', false)
                ->assertSee('content="index, follow', false);
            $types = $this->types($this->jsonLd($res->getContent())[0]);
            $this->assertContains($schemaType, $types);
            $this->assertContains('BreadcrumbList', $types);
        }
    }

    public function test_category_page_has_collection_schema_and_pages_without_meta_get_defaults(): void
    {
        config(['tera.index_directory' => true]);
        $cat = \App\Models\Category::active()->first();
        $res = $this->get(route('category', $cat->slug))->assertOk();
        $types = $this->types($this->jsonLd($res->getContent())[0]);
        $this->assertContains('CollectionPage', $types);
        $this->assertContains('BreadcrumbList', $types);
        // Pages that set nothing fall back to the site title and description.
        $this->get(route('martyrs'))->assertOk()->assertSee('<title>', false)->assertSee('name="description"', false);
    }

    public function test_private_pages_are_noindex(): void
    {
        $this->get('/search')->assertOk()->assertSee('noindex', false);
    }
}
