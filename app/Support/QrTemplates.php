<?php

namespace App\Support;

/**
 * QR card designs.
 *
 * Every design is one blade file inside resources/views/qr-templates/.
 * Adding a file adds a design: the folder is discovered at runtime, so there
 * is no list to keep in sync. The first line of each file is a JSON comment
 * with the palette and the layout flags; the rest of the file is the card
 * markup that gets included inside the card shell.
 */
class QrTemplates
{
    public const DEFAULT = 'classic';

    public const FOLDER = 'qr-templates';

    /** Cached per request. */
    private static ?array $cache = null;

    /**
     * @return array<string, array{label:string, order:int, variant:string, pattern:string, vars:array<string,string>}>
     */
    public static function all(): array
    {
        if (self::$cache !== null) {
            return self::$cache;
        }

        $dir = resource_path('views/'.self::FOLDER);
        $found = [];

        foreach (glob($dir.'/*.blade.php') ?: [] as $file) {
            $id = basename($file, '.blade.php');
            if (str_starts_with($id, '_')) {
                continue;
            }
            $meta = self::readMeta($file);
            if ($meta === null) {
                continue;
            }
            $found[$id] = $meta;
        }

        uasort($found, fn ($a, $b) => [$a['order'], $a['label']] <=> [$b['order'], $b['label']]);

        return self::$cache = $found;
    }

    public static function ids(): array
    {
        return array_keys(self::all());
    }

    public static function exists(?string $id): bool
    {
        return is_string($id) && array_key_exists($id, self::all());
    }

    /**
     * @return array{label:string, order:int, variant:string, pattern:string, vars:array<string,string>}
     */
    public static function get(?string $id): array
    {
        $all = self::all();

        return $all[self::exists($id) ? $id : self::DEFAULT] ?? self::fallback();
    }

    /** Used when the folder is empty or unreadable. */
    public static function fallback(): array
    {
        return [
            'label' => 'كلاسيك',
            'order' => 1,
            'variant' => 'standard',
            'pattern' => 'none',
            'vars' => [
                'bg' => '#FFFFFF', 'ink' => '#0B3B2C', 'muted' => '#71827A',
                'accent' => '#146B49', 'accent-ink' => '#FFFFFF', 'soft' => '#E9F3EE',
                'line' => '#EAE4D6', 'qr' => '#0F5138', 'qr-ink' => '#0B3B2C',
            ],
        ];
    }

    private static function readMeta(string $file): ?array
    {
        $head = (string) @file_get_contents($file, false, null, 0, 4096);
        if ($head === '' || ! preg_match('/qr-template:\s*(\{[^\n]*?\})\s*--\}\}/', $head, $m)) {
            return null;
        }
        $raw = json_decode($m[1], true);
        if (! is_array($raw)) {
            return null;
        }

        $vars = [];
        foreach (['bg', 'ink', 'muted', 'accent', 'accent-ink', 'soft', 'line', 'qr', 'qr-ink'] as $key) {
            $vars[$key] = isset($raw[$key]) && is_string($raw[$key]) ? $raw[$key] : self::fallback()['vars'][$key];
        }

        return [
            'label' => isset($raw['label']) && is_string($raw['label']) ? $raw['label'] : ucfirst(basename($file, '.blade.php')),
            'order' => isset($raw['order']) ? (int) $raw['order'] : 99,
            'variant' => in_array($raw['variant'] ?? '', ['standard', 'minimal', 'bold', 'frame'], true) ? $raw['variant'] : 'standard',
            'pattern' => in_array($raw['pattern'] ?? '', ['none', 'dots', 'glow', 'stripes'], true) ? $raw['pattern'] : 'none',
            'vars' => $vars,
        ];
    }
}
