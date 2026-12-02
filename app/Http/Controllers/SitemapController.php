<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Offer;
use App\Models\Place;
use App\Models\Post;
use App\Models\Teacher;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\Response;

/**
 * sitemap.xml from the real data. Every URL is absolute and built from the
 * domain the site is served from (APP_URL / request host). Admin, search,
 * order and form pages are never listed. Directory pages (places, teachers,
 * categories, lists) only appear when TERA_INDEX_DIRECTORY=true, the same
 * switch that removes their noindex tag, so the sitemap never lists a page
 * that tells Google not to index it.
 */
class SitemapController extends Controller
{
    public function index(): Response
    {
        $urls = [];
        $add = function (string $loc, ?Carbon $lastmod, string $freq, string $prio) use (&$urls) {
            $urls[] = compact('loc', 'lastmod', 'freq', 'prio');
        };
        $latest = fn ($query, string $col = 'updated_at') => ($v = $query->max($col)) ? Carbon::parse($v) : null;

        $add(route('home'), $latest(Place::active()), 'daily', '1.0');
        $add(route('community'), $latest(Post::published()), 'daily', '0.7');
        $add(route('offers'), $latest(Offer::live()), 'daily', '0.7');
        foreach (['about', 'martyrs', 'facebook', 'nearby', 'contact', 'add-place'] as $name) {
            $add(route($name), null, 'monthly', '0.5');
        }

        if (config('tera.index_directory')) {
            $add(route('teachers'), $latest(Teacher::active()), 'weekly', '0.6');
            $add(route('drivers'), null, 'monthly', '0.5');
            foreach (Category::active()->get() as $c) {
                $add(route('category', $c->slug), $c->updated_at, 'weekly', '0.7');
            }
            foreach (Place::active()->get() as $p) {
                $add(route('place', $p->slug), $p->updated_at, 'weekly', '0.8');
            }
            foreach (Teacher::active()->get() as $t) {
                $add(route('teacher', $t->slug), $t->updated_at, 'monthly', '0.6');
            }
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
        foreach ($urls as $u) {
            $xml .= '  <url><loc>'.htmlspecialchars($u['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8').'</loc>'
                .($u['lastmod'] ? '<lastmod>'.$u['lastmod']->toAtomString().'</lastmod>' : '')
                .'<changefreq>'.$u['freq'].'</changefreq><priority>'.$u['prio'].'</priority></url>'."\n";
        }
        $xml .= '</urlset>'."\n";

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
