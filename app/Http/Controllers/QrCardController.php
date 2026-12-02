<?php

namespace App\Http\Controllers;

use App\Models\Place;
use App\Support\QrCode;
use App\Support\QrTemplates;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class QrCardController extends Controller
{
    private const SIZES = ['a4', 'sticker'];

    /** The print-ready card for one place (A4 poster or small sticker). */
    public function show(Request $request, Place $place): Response
    {
        $template = QrTemplates::exists($request->query('t')) ? $request->query('t') : QrTemplates::DEFAULT;
        $tpl = QrTemplates::get($template);
        $size = $this->pick($request->query('s'), self::SIZES, 'a4');
        $url = route('place', $place->slug);
        $host = preg_replace('#^www\.#', '', (string) parse_url($url, PHP_URL_HOST));

        return response()
            ->view('admin.qr-card', [
                'place' => $place->loadMissing('category'),
                'template' => $template,
                'tpl' => $tpl,
                'templates' => QrTemplates::all(),
                'size' => $size,
                'url' => $url,
                'host' => $host,
                'short' => $host.'/p/'.$place->slug,
                'qr' => QrCode::svg($url, [
                    'level' => 'M',
                    'pixel' => 1,
                    'quiet' => 2,
                    'dark' => $tpl['vars']['qr-ink'],
                    'light' => '#FFFFFF',
                ]),
                'site' => setting('site.name', 'تيره'),
            ])
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }

    /** The bare code as a high-resolution PNG, for sticking onto any design. */
    public function png(Place $place): Response
    {
        $png = QrCode::png(route('place', $place->slug), 32, 4, '#0B3B2C', '#FFFFFF', 'M');

        return response($png, 200, [
            'Content-Type' => 'image/png',
            'Content-Disposition' => 'attachment; filename="'.$this->filename($place).'.png"',
            'Cache-Control' => 'private, max-age=0, no-store',
        ]);
    }

    /** The bare code as a vector SVG, for printing at any size. */
    public function svg(Place $place): Response
    {
        $svg = QrCode::svg(route('place', $place->slug), [
            'level' => 'M',
            'pixel' => 12,
            'quiet' => 4,
            'dark' => '#0B3B2C',
            'light' => '#FFFFFF',
        ]);

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$this->filename($place).'.svg"',
            'Cache-Control' => 'private, max-age=0, no-store',
        ]);
    }

    private function pick(?string $value, array $allowed, string $fallback): string
    {
        return in_array($value, $allowed, true) ? $value : $fallback;
    }

    private function filename(Place $place): string
    {
        $slug = Str::slug((string) $place->slug);

        return 'qr-'.($slug !== '' ? $slug : 'place-'.$place->getKey());
    }
}
