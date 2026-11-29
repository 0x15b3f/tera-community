<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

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
}
