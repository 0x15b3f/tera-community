<?php

namespace App\Http\Controllers;

use App\Models\Place;
use App\Support\QrCode;
use App\Support\QrSubjects;
use App\Support\QrTemplates;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class QrCardController extends Controller
{
    private const SIZES = ['a4', 'sticker'];

    /** The print-ready card for one place (kept for old links). */
    public function show(Request $request, Place $place): Response
    {
        return $this->card($request, QrSubjects::describe('place', $place->loadMissing('category')));
    }

    public function png(Place $place): Response
    {
        return $this->pngFor(QrSubjects::describe('place', $place));
    }

    public function svg(Place $place): Response
    {
        return $this->svgFor(QrSubjects::describe('place', $place));
    }

    /** Card / PNG / SVG for any type: place, teacher, driver or offer. */
    public function showItem(Request $request, string $type, string $key): Response
    {
        return $this->card($request, $this->subject($type, $key));
    }

    public function pngItem(string $type, string $key): Response
    {
        return $this->pngFor($this->subject($type, $key));
    }

    public function svgItem(string $type, string $key): Response
    {
        return $this->svgFor($this->subject($type, $key));
    }

    private function subject(string $type, string $key): object
    {
        abort_unless(QrSubjects::exists($type), 404);

        return QrSubjects::find($type, $key) ?? abort(404);
    }

    private function card(Request $request, object $item): Response
    {
        $template = QrTemplates::exists($request->query('t')) ? $request->query('t') : QrTemplates::DEFAULT;
        $tpl = QrTemplates::get($template);
        $size = $this->pick($request->query('s'), self::SIZES, 'a4');
        $isPlace = $item->type === 'place';

        return response()
            ->view('admin.qr-card', [
                'item' => $item,
                // Compatibility: template files from before rev10 still read $place.
                // If one of them is left on the server, the card keeps working.
                'place' => (object) [
                    'name' => $item->name,
                    'tagline' => $item->tagline,
                    'slug' => $item->key,
                    'category' => filled($item->label) ? (object) ['name' => $item->label, 'icon' => $item->icon] : null,
                ],
                'template' => $template,
                'tpl' => $tpl,
                'templates' => QrTemplates::all(),
                'size' => $size,
                'url' => $item->url,
                'host' => $item->host,
                'short' => $item->short,
                'backUrl' => route('admin.qr', ['type' => $item->type]),
                'pngUrl' => $isPlace ? route('admin.qr.png', $item->key) : route('admin.qr.item.png', [$item->type, $item->key]),
                'svgUrl' => $isPlace ? route('admin.qr.svg', $item->key) : route('admin.qr.item.svg', [$item->type, $item->key]),
                'qr' => QrCode::svg($item->url, [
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
    private function pngFor(object $item): Response
    {
        $png = QrCode::png($item->url, 32, 4, '#0B3B2C', '#FFFFFF', 'M');

        return response($png, 200, [
            'Content-Type' => 'image/png',
            'Content-Disposition' => 'attachment; filename="'.$item->filename.'.png"',
            'Cache-Control' => 'private, max-age=0, no-store',
        ]);
    }

    /** The bare code as a vector SVG, for printing at any size. */
    private function svgFor(object $item): Response
    {
        $svg = QrCode::svg($item->url, [
            'level' => 'M',
            'pixel' => 12,
            'quiet' => 4,
            'dark' => '#0B3B2C',
            'light' => '#FFFFFF',
        ]);

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$item->filename.'.svg"',
            'Cache-Control' => 'private, max-age=0, no-store',
        ]);
    }

    private function pick(?string $value, array $allowed, string $fallback): string
    {
        return in_array($value, $allowed, true) ? $value : $fallback;
    }

}
