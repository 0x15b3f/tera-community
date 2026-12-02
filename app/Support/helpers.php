<?php

use App\Models\Setting;

if (! function_exists('ar_num')) {
    /**
     * Convert Latin digits to Arabic-Indic digits for display (design fidelity).
     */
    function ar_num(string|int|float|null $value): string
    {
        if ($value === null) {
            return '';
        }

        return strtr((string) $value, [
            '0' => '٠', '1' => '١', '2' => '٢', '3' => '٣', '4' => '٤',
            '5' => '٥', '6' => '٦', '7' => '٧', '8' => '٨', '9' => '٩',
            ',' => '٬',
        ]);
    }
}

if (! function_exists('distance_label')) {
    /**
     * Human distance label in Arabic: "٢٥٠ م" or "١.٢ كم".
     */
    function distance_label(int|float|null $meters): string
    {
        if ($meters === null) {
            return '';
        }

        $meters = (int) round($meters);

        if ($meters >= 1000) {
            return ar_num(number_format($meters / 1000, 1, '.', '')).' كم';
        }

        return ar_num($meters).' م';
    }
}

if (! function_exists('setting')) {
    function setting(string $key, ?string $default = null): ?string
    {
        return Setting::get($key, $default);
    }
}

if (! function_exists('category_link')) {
    /**
     * «مدرسين» and «سناتر» are place categories with no places: the teachers
     * live in their own table and have their own page. Their tile has to open
     * that page, not an empty list.
     */
    function category_link(\App\Models\Category $category): string
    {
        $teacherType = ['teachers' => 'private', 'centers' => 'center'][$category->slug] ?? null;

        return $teacherType
            ? route('teachers', ['type' => $teacherType])
            : route('category', $category->slug);
    }
}

if (! function_exists('wa_link')) {
    /**
     * Build a wa.me link from a local Egyptian number, optionally with the
     * first message pre-filled. Empty string when there is no number, so the
     * button can be hidden instead of linking to nowhere.
     */
    function wa_link(?string $phone, ?string $text = null): string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);

        if (str_starts_with($digits, '00')) {
            $digits = substr($digits, 2);
        } elseif (str_starts_with($digits, '0')) {
            $digits = '20'.substr($digits, 1);
        }

        if ($digits === '') {
            return '';
        }

        $url = 'https://wa.me/'.$digits;

        if (filled($text)) {
            $url .= '?text='.rawurlencode($text);
        }

        return $url;
    }
}

if (! function_exists('tel_link')) {
    function tel_link(?string $phone): string
    {
        return 'tel:'.preg_replace('/[^\d+]/', '', (string) $phone);
    }
}

if (! function_exists('maps_link')) {
    /**
     * Directions link that works on phones without an API key.
     */
    function maps_link(float|string|null $lat, float|string|null $lng, ?string $label = null): string
    {
        // Only ever point at saved coordinates, never a search by name.
        if ($lat === null || $lng === null || $lat === '' || $lng === '') {
            return '';
        }

        return 'https://www.google.com/maps/search/?api=1&query='.$lat.','.$lng;
    }
}

if (! function_exists('day_name')) {
    function day_name(int $day): string
    {
        return ['الأحد', 'الاثنين', 'الثلاثاء', 'الأربعاء', 'الخميس', 'الجمعة', 'السبت'][$day] ?? '';
    }
}
