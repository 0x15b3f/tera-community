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

    /** Follow a short link on the server; returns the final URL or null. */
    public static function expand(string $input): ?string
    {
        if (! preg_match('~https?://[^\s]+~i', $input, $m)) {
            return null;
        }
        try {
            $r = \Illuminate\Support\Facades\Http::timeout(6)->withOptions(['allow_redirects' => ['track_redirects' => true]])->get($m[0]);
            $hist = $r->header('X-Guzzle-Redirect-History');
            $last = $hist ? trim(explode(',', $hist)[count(explode(',', $hist)) - 1]) : null;

            return $last ?: null;
        } catch (\Throwable) {
            return null;
        }
    }
}
