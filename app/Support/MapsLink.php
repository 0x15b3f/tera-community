<?php

namespace App\Support;

class MapsLink
{
    /** @return array{0:string,1:string}|null [lat, lng] */
    public static function parse(string $input): ?array
    {
        // Arabic-Indic digits and separators to ASCII, drop RTL/invisible marks.
        $s = strtr($input, [
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
            '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
            '٫' => '.', '،' => ',', '؛' => ',',
        ]);
        $s = preg_replace('/[\x{200E}\x{200F}\x{202A}-\x{202E}\x{2066}-\x{2069}\x{FEFF}\x{00A0}]/u', ' ', $s);
        $s = urldecode(trim($s));

        $n = '(-?\d{1,3}(?:\.\d+)?)';
        $patterns = [
            '/!3d'.$n.'!4d'.$n.'/',                       // place pin
            '/@'.$n.'\s*,\s*'.$n.'/',                      // @lat,lng
            '/[?&](?:q|ll|query|center|destination)=\s*'.$n.'\s*,\s*'.$n.'/',
            '/(?<![\d.])'.$n.'\s*[,\s]\s*'.$n.'(?![\d])/', // plain "lat, lng"
        ];
        foreach ($patterns as $p) {
            if (preg_match($p, $s, $m)) {
                $lat = (float) $m[1];
                $lng = (float) $m[2];
                if (abs($lat) <= 90 && abs($lng) <= 180) {
                    return [rtrim(rtrim(number_format($lat, 7, '.', ''), '0'), '.'), rtrim(rtrim(number_format($lng, 7, '.', ''), '0'), '.')];
                }
            }
        }

        return null;
    }

    public static function isShort(string $input): bool
    {
        return (bool) preg_match('~(maps\.app\.goo\.gl|goo\.gl/maps|g\.co/kgs)~i', $input);
    }

    /** Hosts a shortened Google Maps link can live on. Nothing else is fetched. */
    private const ALLOWED_HOSTS = [
        'maps.app.goo.gl', 'goo.gl', 'g.co',
        'maps.google.com', 'www.google.com', 'google.com',
        'maps.google.com.eg', 'www.google.com.eg',
    ];

    /**
     * Is this URL something we are willing to request from the server?
     * The host must be a Google Maps host and must not resolve to a private
     * or reserved address (that would turn the form into a probe of the
     * host's own network).
     */
    public static function isAllowedUrl(string $url): bool
    {
        $parts = parse_url($url);

        if (! $parts || empty($parts['host'])) {
            return false;
        }

        if (! in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true)) {
            return false;
        }

        $host = strtolower($parts['host']);

        if (! in_array($host, self::ALLOWED_HOSTS, true)) {
            return false;
        }

        $ip = gethostbyname($host);

        if (filter_var($ip, FILTER_VALIDATE_IP)
            && ! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            return false;
        }

        return true;
    }

    /** Follow a short link on the server; returns the final URL or null. */
    public static function expand(string $input): ?string
    {
        if (! preg_match('~https?://[^\s]+~i', $input, $m)) {
            return null;
        }

        $url = $m[0];

        // Only the first URL is ever requested, and only if it is a Google
        // Maps host; the old code requested whatever came first in the text.
        if (! self::isAllowedUrl($url)) {
            return null;
        }

        try {
            $r = \Illuminate\Support\Facades\Http::timeout(6)
                ->withOptions(['allow_redirects' => [
                    'max' => 3,
                    'track_redirects' => true,
                    // Checked on every hop, not only at the end, so a short
                    // link cannot be pointed at the host's own network.
                    'on_redirect' => function ($request, $response, $uri) {
                        if (! self::isAllowedUrl((string) $uri)) {
                            throw new \RuntimeException('redirect leaves the allowed hosts');
                        }
                    },
                ]])
                ->get($url);

            // Guzzle knows the address it actually ended on. (The old code
            // split the redirect-history header on commas, which cut Google
            // Maps URLs in half because they contain commas.)
            $last = $r->effectiveUri() ? (string) $r->effectiveUri() : null;

            if ($last && ! self::isAllowedUrl($last)) {
                return null;
            }

            return $last ?: null;
        } catch (\Throwable) {
            return null;
        }
    }
}
