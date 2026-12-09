<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Driver;
use App\Models\Offer;
use App\Models\Place;
use App\Models\Setting;
use App\Models\Teacher;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Sends a full JSON snapshot of the village directory to the mirror.
 *
 * The main site's host answers outside requests with a JavaScript challenge
 * and blocks some hostnames outright, so the app cannot read an API from it.
 * The mirror is a Firebase Realtime Database in the same project the app uses
 * for push notifications: public read, writes only from this server, using the
 * service account that already lives on the host for FCM.
 *
 * The site pushes the whole snapshot after any change, so the mirror always
 * holds the latest copy.
 */
class Mirror
{
    /**
     * One push per request, however many models were saved.
     */
    protected static bool $queued = false;

    public static function enabled(): bool
    {
        return (bool) config('tera.mirror.enabled')
            && (string) config('tera.mirror.url') !== ''
            && is_file((string) config('tera.mirror.credentials'));
    }

    /**
     * Queue a push to run after the response is sent, so admin saves stay fast.
     */
    public static function pushLater(): void
    {
        if (! self::enabled() || self::$queued) {
            return;
        }

        self::$queued = true;

        defer(function (): void {
            self::push();
        });
    }

    public static function push(): bool
    {
        if (! self::enabled()) {
            return false;
        }

        try {
            $json = json_encode(
                self::snapshot(),
                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE
            );
        } catch (\Throwable $e) {
            Log::warning('Tera mirror: could not build the snapshot: '.$e->getMessage());

            return false;
        }

        if ($json === false) {
            Log::warning('Tera mirror: snapshot did not encode to JSON');

            return false;
        }

        $token = self::accessToken();

        if ($token === null) {
            return false;
        }

        try {
            $response = Http::withToken($token)
                ->withBody($json, 'application/json')
                ->connectTimeout((int) config('tera.mirror.connect_timeout', 4))
                ->timeout((int) config('tera.mirror.timeout', 10))
                ->put((string) config('tera.mirror.url'));

            if (! $response->successful()) {
                // A rejected token is worth dropping so the next save mints a fresh one.
                if (in_array($response->status(), [401, 403], true)) {
                    Cache::forget(self::tokenCacheKey());
                }

                Log::warning('Tera mirror: push rejected', [
                    'status' => $response->status(),
                    'body' => mb_substr($response->body(), 0, 300),
                ]);

                return false;
            }

            return true;
        } catch (\Throwable $e) {
            Log::warning('Tera mirror: push failed: '.$e->getMessage());

            return false;
        }
    }

    protected static function tokenCacheKey(): string
    {
        return 'tera.mirror.access_token';
    }

    /**
     * A Google access token for the service account already on the host, with
     * the scope the Realtime Database needs. Cached until shortly before it
     * expires, so most pushes cost no extra round trip.
     */
    protected static function accessToken(): ?string
    {
        $cached = Cache::get(self::tokenCacheKey());

        if (is_string($cached) && $cached !== '') {
            return $cached;
        }

        $path = (string) config('tera.mirror.credentials');

        if (! is_file($path)) {
            Log::warning('Tera mirror: service account file not found at '.$path);

            return null;
        }

        $account = json_decode((string) file_get_contents($path), true);

        if (! is_array($account) || empty($account['client_email']) || empty($account['private_key'])) {
            Log::warning('Tera mirror: service account file is not a valid key at '.$path);

            return null;
        }

        $now = time();
        $header = self::base64Url(json_encode(['alg' => 'RS256', 'typ' => 'JWT']));
        $claims = self::base64Url(json_encode([
            'iss' => $account['client_email'],
            'scope' => 'https://www.googleapis.com/auth/firebase.database https://www.googleapis.com/auth/userinfo.email',
            'aud' => 'https://oauth2.googleapis.com/token',
            'iat' => $now,
            'exp' => $now + 3600,
        ]));

        $key = openssl_pkey_get_private((string) $account['private_key']);

        if ($key === false || ! openssl_sign($header.'.'.$claims, $signature, $key, OPENSSL_ALGO_SHA256)) {
            Log::warning('Tera mirror: could not sign the Google token request');

            return null;
        }

        $assertion = $header.'.'.$claims.'.'.self::base64Url($signature);

        try {
            $response = Http::asForm()
                ->connectTimeout((int) config('tera.mirror.connect_timeout', 4))
                ->timeout((int) config('tera.mirror.timeout', 10))
                ->post('https://oauth2.googleapis.com/token', [
                    'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                    'assertion' => $assertion,
                ]);
        } catch (\Throwable $e) {
            Log::warning('Tera mirror: Google token request failed: '.$e->getMessage());

            return null;
        }

        if (! $response->successful()) {
            Log::warning('Tera mirror: Google token rejected', [
                'status' => $response->status(),
                'body' => mb_substr($response->body(), 0, 300),
            ]);

            return null;
        }

        $token = $response->json('access_token');

        if (! is_string($token) || $token === '') {
            Log::warning('Tera mirror: Google token response had no access_token');

            return null;
        }

        $lifetime = max(120, (int) $response->json('expires_in', 3600) - 300);
        Cache::put(self::tokenCacheKey(), $token, $lifetime);

        return $token;
    }

    protected static function base64Url(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }

    /**
     * Everything the app shows, in one document.
     */
    public static function snapshot(): array
    {
        $settings = Setting::all_cached();

        return [
            'schema' => 1,
            'generated_at' => now()->toIso8601String(),
            'site' => [
                'name' => $settings['site.name'] ?? null,
                'tagline' => $settings['site.tagline'] ?? null,
                'phone' => $settings['site.phone'] ?? null,
                'whatsapp' => $settings['site.whatsapp'] ?? null,
                'lat' => isset($settings['site.village_lat']) ? (float) $settings['site.village_lat'] : null,
                'lng' => isset($settings['site.village_lng']) ? (float) $settings['site.village_lng'] : null,
            ],
            'categories' => Category::query()
                ->active()
                ->ordered()
                ->get()
                ->map(fn (Category $category) => [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'icon' => $category->icon,
                    'theme' => $category->theme,
                    'tagline' => $category->tagline,
                    'sort_order' => $category->sort_order,
                ])->values()->all(),
            'places' => Place::query()
                ->active()
                ->with(['category:id,name,slug', 'hours'])
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get()
                ->map(fn (Place $place) => [
                    'id' => $place->id,
                    'name' => $place->name,
                    'slug' => $place->slug,
                    'category' => $place->category?->slug,
                    'category_name' => $place->category?->name,
                    'tagline' => $place->tagline,
                    'description' => $place->description,
                    'address' => $place->address,
                    'phone' => $place->phone,
                    'whatsapp' => $place->whatsapp,
                    'lat' => $place->lat,
                    'lng' => $place->lng,
                    'rating' => $place->rating,
                    'reviews_count' => $place->reviews_count,
                    'icon' => $place->icon,
                    'theme' => $place->theme,
                    'is_featured' => $place->is_featured,
                    'sort_order' => $place->sort_order,
                    'hours' => $place->hours->map(fn ($hour) => [
                        'day' => $hour->day_of_week,
                        'opens_at' => $hour->opens_at,
                        'closes_at' => $hour->closes_at,
                        'is_closed' => $hour->is_closed,
                    ])->values()->all(),
                ])->values()->all(),
            'teachers' => Teacher::query()
                ->active()
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get()
                ->map(fn (Teacher $teacher) => [
                    'id' => $teacher->id,
                    'name' => $teacher->name,
                    'slug' => $teacher->slug,
                    'type' => $teacher->type,
                    'subject' => $teacher->subject,
                    'stages' => $teacher->stages,
                    'bio' => $teacher->bio,
                    'phone' => $teacher->phone,
                    'whatsapp' => $teacher->whatsapp,
                    'address' => $teacher->address,
                    'lat' => $teacher->lat,
                    'lng' => $teacher->lng,
                    'rating' => $teacher->rating,
                    'reviews_count' => $teacher->reviews_count,
                    'price_note' => $teacher->price_note,
                    'accepting' => $teacher->accepting,
                    'sort_order' => $teacher->sort_order,
                ])->values()->all(),
            'drivers' => Driver::query()
                ->active()
                ->get()
                ->map(fn (Driver $driver) => [
                    'id' => $driver->id,
                    'name' => $driver->name,
                    'line' => $driver->line,
                    'phone' => $driver->phone,
                    'whatsapp' => $driver->whatsapp,
                    'note' => $driver->note,
                    'sort_order' => $driver->sort_order,
                ])->values()->all(),
            'offers' => Offer::query()
                ->live()
                ->with('place:id,name,slug')
                ->orderBy('sort_order')
                ->get()
                ->map(fn (Offer $offer) => [
                    'id' => $offer->id,
                    'title' => $offer->title,
                    'description' => $offer->description,
                    'badge' => $offer->badge,
                    'cta_label' => $offer->cta_label,
                    'theme' => $offer->theme,
                    'starts_at' => $offer->starts_at?->toDateString(),
                    'ends_at' => $offer->ends_at?->toDateString(),
                    'is_featured' => $offer->is_featured,
                    'place' => $offer->place ? [
                        'id' => $offer->place->id,
                        'name' => $offer->place->name,
                        'slug' => $offer->place->slug,
                    ] : null,
                ])->values()->all(),
        ];
    }
}
