<?php

namespace App\Livewire;

use App\Models\Place;
use App\Models\PlaceReport;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;

class PlacePage extends Component
{
    public Place $place;

    public bool $showReport = false;

    public string $reportReason = '';

    public string $reportNote = '';

    public bool $reportSent = false;

    /** Hidden field: a person never fills it, so a filled one is a bot. */
    public string $website = '';

    public function mount(Place $place): void
    {
        abort_unless($place->is_active, 404);

        $this->place = $place->load(['category', 'hours', 'tags', 'photos', 'offers']);
    }

    public function setReason(string $reason): void
    {
        if (array_key_exists($reason, PlaceReport::REASONS)) {
            $this->reportReason = $reason;
        }
    }

    /**
     * "الرقم غلط أو المكان اتقفل" — stored for the admin to review.
     */
    public function submitReport(): void
    {
        // Bots: answer like a success and store nothing.
        if (filled($this->website)) {
            $this->reset('reportReason', 'reportNote', 'showReport');
            $this->reportSent = true;

            return;
        }

        // Five reports an hour from one visitor.
        $key = 'report|'.sha1(request()->ip().'|'.(string) request()->userAgent());

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->addError('reportReason', 'وصلتنا تبليغات كتير من نفس الجهاز. جرّب تاني بعد شوية.');

            return;
        }

        $data = $this->validate([
            'reportReason' => ['required', 'in:'.implode(',', array_keys(PlaceReport::REASONS))],
            'reportNote' => ['nullable', 'string', 'max:300'],
        ], [
            'reportReason.required' => 'اختار نوع المشكلة الأول.',
            'reportReason.in' => 'اختار نوع المشكلة من اللي تحت.',
            'reportNote.max' => 'الكلام طويل، اختصره شوية.',
        ]);

        $this->place->reports()->create([
            'reason' => $data['reportReason'],
            'note' => ($data['reportNote'] ?? '') ?: null,
            'reporter_ip' => request()->ip(),
        ]);

        RateLimiter::hit($key, 3600);

        $this->reset('reportReason', 'reportNote', 'showReport');
        $this->reportSent = true;
    }

    public function render()
    {
        $lat = (float) setting('site.village_lat', '30.0444000');
        $lng = (float) setting('site.village_lng', '31.2357000');

        $distance = $this->place->lat && $this->place->lng
            ? (int) round(Place::haversine($lat, $lng, $this->place->lat, $this->place->lng))
            : null;

        $photo = $this->place->photos->first();
        $tagline = $this->place->tagline ?: ($this->place->category?->name ?? 'خدمة');
        // The preview of a place: its own name, its tagline and where it is.
        // The village is added only when the address doesn't already name it.
        $where = trim((string) $this->place->address);
        if ($where !== '' && ! str_contains($where, 'تير')) {
            $where .= '، تيره';
        }
        $placeDescription = $tagline
            .($where !== '' ? ' — '.$where : ' في قرية تيره (تيرة)')
            .'. الأرقام ومواعيد العمل والموقع على دليل تيره.';

        $related = Place::active()
            ->where('category_id', $this->place->category_id)
            ->whereKeyNot($this->place->id)
            ->with(['category', 'hours', 'tags'])
            ->take(4)
            ->get();

        return view('livewire.place-page', [
            'place' => $this->place,
            'status' => $this->place->statusLabel(),
            'distance' => $distance,
            'related' => Place::withDistance($related, $lat, $lng),
        ])->layout('components.layouts.app', [
            'title' => $this->place->name,
            'description' => $this->place->name.' — '.$tagline.' في قرية تيره (تيرة). '.($this->place->address ? 'العنوان: '.$this->place->address.'. ' : '').'الأرقام ومواعيد العمل والموقع على الخريطة.',
            'ogTitle' => $this->place->name,
            'ogDescription' => $placeDescription,
            'ogImage' => $photo?->url(),
            'ogImageAlt' => $this->place->name.' — '.$tagline.' في تيره',
            'canonical' => route('place', $this->place->slug),
            'noindex' => ! config('tera.index_directory'),
            'ogType' => 'place',
            'schema' => \App\Support\Seo::graph(array_filter([
                '@id' => route('place', $this->place->slug).'#place',
                '@type' => 'LocalBusiness',
                'name' => $this->place->name,
                'description' => $this->place->tagline ?: $this->place->description,
                'url' => route('place', $this->place->slug),
                'telephone' => $this->place->phone ?: null,
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => $this->place->address ?: null,
                    'addressLocality' => 'تيره',
                    'addressCountry' => 'EG',
                ],
                'geo' => ($this->place->lat && $this->place->lng) ? [
                    '@type' => 'GeoCoordinates',
                    'latitude' => $this->place->lat,
                    'longitude' => $this->place->lng,
                ] : null,
                'aggregateRating' => ($this->place->reviews_count > 0) ? [
                    '@type' => 'AggregateRating',
                    'ratingValue' => (float) $this->place->rating,
                    'reviewCount' => $this->place->reviews_count,
                ] : null,
            ]), \App\Support\Seo::breadcrumbs(array_filter([
                'الرئيسية' => url('/'),
                (string) ($this->place->category->name ?? '') => $this->place->category ? route('category', $this->place->category->slug) : null,
                $this->place->name => route('place', $this->place->slug),
            ]))),
        ]);
    }
}
