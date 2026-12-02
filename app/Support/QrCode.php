<?php

namespace App\Support;

/**
 * QR code encoder with no external dependency.
 *
 * Byte mode only (any UTF-8 text works), error correction L/M/Q/H,
 * versions 1-20 (up to ~660 bytes). Returns a boolean module matrix and can
 * render it as crisp SVG (for print) or PNG (for download).
 */
class QrCode
{
    public const LEVELS = ['L', 'M', 'Q', 'H'];

    /** Max version we carry tables for. */
    public const MAX_VERSION = 20;

    /** Format-info value per error correction level. */
    private const FORMAT_BITS = ['L' => 1, 'M' => 0, 'Q' => 3, 'H' => 2];

    /**
     * Reed-Solomon block table: flat list, index = (version - 1) * 4 + level index.
     * Each row is either [blocks, totalPerBlock, dataPerBlock] or the two-group
     * form [blocks1, total1, data1, blocks2, total2, data2].
     */
    private const RS = [
        [1, 26, 19],
        [1, 26, 16],
        [1, 26, 13],
        [1, 26, 9],
        [1, 44, 34],
        [1, 44, 28],
        [1, 44, 22],
        [1, 44, 16],
        [1, 70, 55],
        [1, 70, 44],
        [2, 35, 17],
        [2, 35, 13],
        [1, 100, 80],
        [2, 50, 32],
        [2, 50, 24],
        [4, 25, 9],
        [1, 134, 108],
        [2, 67, 43],
        [2, 33, 15, 2, 34, 16],
        [2, 33, 11, 2, 34, 12],
        [2, 86, 68],
        [4, 43, 27],
        [4, 43, 19],
        [4, 43, 15],
        [2, 98, 78],
        [4, 49, 31],
        [2, 32, 14, 4, 33, 15],
        [4, 39, 13, 1, 40, 14],
        [2, 121, 97],
        [2, 60, 38, 2, 61, 39],
        [4, 40, 18, 2, 41, 19],
        [4, 40, 14, 2, 41, 15],
        [2, 146, 116],
        [3, 58, 36, 2, 59, 37],
        [4, 36, 16, 4, 37, 17],
        [4, 36, 12, 4, 37, 13],
        [2, 86, 68, 2, 87, 69],
        [4, 69, 43, 1, 70, 44],
        [6, 43, 19, 2, 44, 20],
        [6, 43, 15, 2, 44, 16],
        [4, 101, 81],
        [1, 80, 50, 4, 81, 51],
        [4, 50, 22, 4, 51, 23],
        [3, 36, 12, 8, 37, 13],
        [2, 116, 92, 2, 117, 93],
        [6, 58, 36, 2, 59, 37],
        [4, 46, 20, 6, 47, 21],
        [7, 42, 14, 4, 43, 15],
        [4, 133, 107],
        [8, 59, 37, 1, 60, 38],
        [8, 44, 20, 4, 45, 21],
        [12, 33, 11, 4, 34, 12],
        [3, 145, 115, 1, 146, 116],
        [4, 64, 40, 5, 65, 41],
        [11, 36, 16, 5, 37, 17],
        [11, 36, 12, 5, 37, 13],
        [5, 109, 87, 1, 110, 88],
        [5, 65, 41, 5, 66, 42],
        [5, 54, 24, 7, 55, 25],
        [11, 36, 12, 7, 37, 13],
        [5, 122, 98, 1, 123, 99],
        [7, 73, 45, 3, 74, 46],
        [15, 43, 19, 2, 44, 20],
        [3, 45, 15, 13, 46, 16],
        [1, 135, 107, 5, 136, 108],
        [10, 74, 46, 1, 75, 47],
        [1, 50, 22, 15, 51, 23],
        [2, 42, 14, 17, 43, 15],
        [5, 150, 120, 1, 151, 121],
        [9, 69, 43, 4, 70, 44],
        [17, 50, 22, 1, 51, 23],
        [2, 42, 14, 19, 43, 15],
        [3, 141, 113, 4, 142, 114],
        [3, 70, 44, 11, 71, 45],
        [17, 47, 21, 4, 48, 22],
        [9, 39, 13, 16, 40, 14],
        [3, 135, 107, 5, 136, 108],
        [3, 67, 41, 13, 68, 42],
        [15, 54, 24, 5, 55, 25],
        [15, 43, 15, 10, 44, 16],
        [4, 144, 116, 4, 145, 117],
        [17, 68, 42],
        [17, 50, 22, 6, 51, 23],
        [19, 46, 16, 6, 47, 17],
        [2, 139, 111, 7, 140, 112],
        [17, 74, 46],
        [7, 54, 24, 16, 55, 25],
        [34, 37, 13],
        [4, 151, 121, 5, 152, 122],
        [4, 75, 47, 14, 76, 48],
        [11, 54, 24, 14, 55, 25],
        [16, 45, 15, 14, 46, 16],
        [6, 147, 117, 4, 148, 118],
        [6, 73, 45, 14, 74, 46],
        [11, 54, 24, 16, 55, 25],
        [30, 46, 16, 2, 47, 17],
        [8, 132, 106, 4, 133, 107],
        [8, 75, 47, 13, 76, 48],
        [7, 54, 24, 22, 55, 25],
        [22, 45, 15, 13, 46, 16],
        [10, 142, 114, 2, 143, 115],
        [19, 74, 46, 4, 75, 47],
        [28, 50, 22, 6, 51, 23],
        [33, 46, 16, 4, 47, 17],
        [8, 152, 122, 4, 153, 123],
        [22, 73, 45, 3, 74, 46],
        [8, 53, 23, 26, 54, 24],
        [12, 45, 15, 28, 46, 16],
        [3, 147, 117, 10, 148, 118],
        [3, 73, 45, 23, 74, 46],
        [4, 54, 24, 31, 55, 25],
        [11, 45, 15, 31, 46, 16],
        [7, 146, 116, 7, 147, 117],
        [21, 73, 45, 7, 74, 46],
        [1, 53, 23, 37, 54, 24],
        [19, 45, 15, 26, 46, 16],
        [5, 145, 115, 10, 146, 116],
        [19, 75, 47, 10, 76, 48],
        [15, 54, 24, 25, 55, 25],
        [23, 45, 15, 25, 46, 16],
        [13, 145, 115, 3, 146, 116],
        [2, 74, 46, 29, 75, 47],
        [42, 54, 24, 1, 55, 25],
        [23, 45, 15, 28, 46, 16],
        [17, 145, 115],
        [10, 74, 46, 23, 75, 47],
        [10, 54, 24, 35, 55, 25],
        [19, 45, 15, 35, 46, 16],
        [17, 145, 115, 1, 146, 116],
        [14, 74, 46, 21, 75, 47],
        [29, 54, 24, 19, 55, 25],
        [11, 45, 15, 46, 46, 16],
        [13, 145, 115, 6, 146, 116],
        [14, 74, 46, 23, 75, 47],
        [44, 54, 24, 7, 55, 25],
        [59, 46, 16, 1, 47, 17],
        [12, 151, 121, 7, 152, 122],
        [12, 75, 47, 26, 76, 48],
        [39, 54, 24, 14, 55, 25],
        [22, 45, 15, 41, 46, 16],
        [6, 151, 121, 14, 152, 122],
        [6, 75, 47, 34, 76, 48],
        [46, 54, 24, 10, 55, 25],
        [2, 45, 15, 64, 46, 16],
        [17, 152, 122, 4, 153, 123],
        [29, 74, 46, 14, 75, 47],
        [49, 54, 24, 10, 55, 25],
        [24, 45, 15, 46, 46, 16],
        [4, 152, 122, 18, 153, 123],
        [13, 74, 46, 32, 75, 47],
        [48, 54, 24, 14, 55, 25],
        [42, 45, 15, 32, 46, 16],
        [20, 147, 117, 4, 148, 118],
        [40, 75, 47, 7, 76, 48],
        [43, 54, 24, 22, 55, 25],
        [10, 45, 15, 67, 46, 16],
        [19, 148, 118, 6, 149, 119],
        [18, 75, 47, 31, 76, 48],
        [34, 54, 24, 34, 55, 25],
        [20, 45, 15, 61, 46, 16],
    ];

    private static ?array $gfExp = null;

    private static ?array $gfLog = null;

    /**
     * Encode $text and return the module matrix.
     *
     * @return array<int, array<int, bool>> rows top to bottom, columns left to right
     */
    public static function encode(string $text, string $level = 'M', ?int $version = null, ?int $mask = null): array
    {
        $level = strtoupper($level);
        if (! in_array($level, self::LEVELS, true)) {
            $level = 'M';
        }

        $bytes = $text === '' ? [] : array_values(unpack('C*', $text));
        $len = count($bytes);

        $ver = $version ?? self::pickVersion($len, $level);
        if ($ver < 1 || $ver > self::MAX_VERSION) {
            throw new \InvalidArgumentException('QR version out of range.');
        }

        $capacityBits = self::dataCodewords($ver, $level) * 8;
        $neededBits = 4 + self::countBits($ver) + 8 * $len;
        if ($neededBits > $capacityBits) {
            throw new \InvalidArgumentException('Text is too long for a QR code.');
        }

        $bits = [];
        self::pushBits($bits, 0b0100, 4);
        self::pushBits($bits, $len, self::countBits($ver));
        foreach ($bytes as $b) {
            self::pushBits($bits, $b, 8);
        }
        self::pushBits($bits, 0, min(4, $capacityBits - count($bits)));
        while (count($bits) % 8 !== 0) {
            $bits[] = 0;
        }

        $codewords = [];
        for ($i = 0, $n = count($bits); $i < $n; $i += 8) {
            $byte = 0;
            for ($j = 0; $j < 8; $j++) {
                $byte = ($byte << 1) | $bits[$i + $j];
            }
            $codewords[] = $byte;
        }
        $totalData = self::dataCodewords($ver, $level);
        for ($k = 0; count($codewords) < $totalData; $k++) {
            $codewords[] = $k % 2 === 0 ? 0xEC : 0x11;
        }

        $codewords = self::interleave($codewords, $ver, $level);

        $masks = $mask === null ? range(0, 7) : [$mask];
        $best = null;
        $bestScore = PHP_INT_MAX;
        foreach ($masks as $m) {
            $matrix = self::draw($ver, $codewords, $level, $m);
            $score = self::penalty($matrix);
            if ($score < $bestScore) {
                $bestScore = $score;
                $best = $matrix;
            }
        }

        return $best;
    }

    /** Smallest version that fits $len bytes at $level. */
    public static function pickVersion(int $len, string $level = 'M'): int
    {
        $level = strtoupper($level);
        if (! in_array($level, self::LEVELS, true)) {
            $level = 'M';
        }
        for ($v = 1; $v <= self::MAX_VERSION; $v++) {
            $needed = 4 + self::countBits($v) + 8 * $len;
            if ($needed <= self::dataCodewords($v, $level) * 8) {
                return $v;
            }
        }

        throw new \InvalidArgumentException('Text is too long for a QR code.');
    }

    /** Number of modules per side for a version. */
    public static function size(int $version): int
    {
        return $version * 4 + 17;
    }

    /**
     * Render the code as an SVG string. $pixel is the module size in px.
     */
    public static function svg(string $text, array $options = []): string
    {
        $o = array_merge([
            'level' => 'M',
            'pixel' => 4,
            'quiet' => 4,
            'dark' => '#0B3D2E',
            'light' => '#FFFFFF',
            'radius' => 0.0,
        ], $options);

        $matrix = self::encode($text, (string) $o['level']);
        $size = count($matrix);
        $quiet = (int) $o['quiet'];
        $pixel = (float) $o['pixel'];
        $full = ($size + $quiet * 2) * $pixel;
        $radius = (float) $o['radius'];

        $path = '';
        for ($y = 0; $y < $size; $y++) {
            for ($x = 0; $x < $size; $x++) {
                if (! $matrix[$y][$x]) {
                    continue;
                }
                $px = ($x + $quiet) * $pixel;
                $py = ($y + $quiet) * $pixel;
                if ($radius > 0) {
                    $path .= sprintf(
                        'M%1$s %2$s h%3$s a%4$s %4$s 0 0 1 %4$s %4$s v%3$s a%4$s %4$s 0 0 1 -%4$s %4$s h-%3$s a%4$s %4$s 0 0 1 -%4$s -%4$s v-%3$s a%4$s %4$s 0 0 1 %4$s -%4$s z',
                        self::num($px + $radius), self::num($py + $radius),
                        self::num($pixel - 2 * $radius), self::num($radius)
                    );
                } else {
                    $path .= 'M'.self::num($px).' '.self::num($py).'h'.self::num($pixel).'v'.self::num($pixel).'h-'.self::num($pixel).'z';
                }
            }
        }

        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 '.self::num($full).' '.self::num($full).'"'
            .' width="'.self::num($full).'" height="'.self::num($full).'"'
            .' shape-rendering="crispEdges" role="img" aria-label="QR">'
            .'<rect width="100%" height="100%" fill="'.e($o['light']).'"/>'
            .'<path d="'.$path.'" fill="'.e($o['dark']).'"/>'
            .'</svg>';
    }

    /**
     * Render the code as PNG bytes (needs the GD extension).
     */
    public static function png(string $text, int $scale = 12, int $quiet = 4, string $dark = '#0B3D2E', string $light = '#FFFFFF', string $level = 'M'): string
    {
        if (! function_exists('imagecreatetruecolor')) {
            throw new \RuntimeException('GD is not available.');
        }

        $matrix = self::encode($text, $level);
        $size = count($matrix);
        $px = ($size + $quiet * 2) * $scale;

        $img = imagecreatetruecolor($px, $px);
        $rgb = self::rgb($light);
        imagefilledrectangle($img, 0, 0, $px, $px, imagecolorallocate($img, $rgb[0], $rgb[1], $rgb[2]));
        $rgb = self::rgb($dark);
        $ink = imagecolorallocate($img, $rgb[0], $rgb[1], $rgb[2]);
        for ($y = 0; $y < $size; $y++) {
            for ($x = 0; $x < $size; $x++) {
                if (! $matrix[$y][$x]) {
                    continue;
                }
                $x0 = ($x + $quiet) * $scale;
                $y0 = ($y + $quiet) * $scale;
                imagefilledrectangle($img, $x0, $y0, $x0 + $scale - 1, $y0 + $scale - 1, $ink);
            }
        }

        ob_start();
        imagepng($img);
        imagedestroy($img);

        return (string) ob_get_clean();
    }

    private static function num(float $v): string
    {
        $s = rtrim(rtrim(number_format($v, 3, '.', ''), '0'), '.');

        return $s === '' || $s === '-' ? '0' : $s;
    }

    private static function rgb(string $hex): array
    {
        $hex = ltrim($hex, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }
        if (strlen($hex) !== 6) {
            return [0, 0, 0];
        }

        return [hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2))];
    }

    private static function pushBits(array &$bits, int $value, int $count): void
    {
        for ($i = $count - 1; $i >= 0; $i--) {
            $bits[] = ($value >> $i) & 1;
        }
    }

    private static function countBits(int $version): int
    {
        return $version <= 9 ? 8 : 16;
    }

    /** @return array<int, array{total:int, data:int}> */
    private static function blocks(int $version, string $level): array
    {
        $row = self::RS[($version - 1) * 4 + array_search($level, self::LEVELS, true)];
        $blocks = [];
        for ($i = 0; $i < count($row); $i += 3) {
            for ($b = 0; $b < $row[$i]; $b++) {
                $blocks[] = ['total' => $row[$i + 1], 'data' => $row[$i + 2]];
            }
        }

        return $blocks;
    }

    private static function dataCodewords(int $version, string $level): int
    {
        $sum = 0;
        foreach (self::blocks($version, $level) as $b) {
            $sum += $b['data'];
        }

        return $sum;
    }

    /** Split data into blocks, add the error correction codewords, then interleave. */
    private static function interleave(array $data, int $version, string $level): array
    {
        $blocks = self::blocks($version, $level);
        $eccLen = $blocks[0]['total'] - $blocks[0]['data'];
        $divisor = self::rsDivisor($eccLen);

        $dataBlocks = [];
        $eccBlocks = [];
        $offset = 0;
        foreach ($blocks as $b) {
            $chunk = array_slice($data, $offset, $b['data']);
            $offset += $b['data'];
            $dataBlocks[] = $chunk;
            $eccBlocks[] = self::rsRemainder($chunk, $divisor);
        }

        $out = [];
        $maxData = max(array_map('count', $dataBlocks));
        for ($i = 0; $i < $maxData; $i++) {
            foreach ($dataBlocks as $chunk) {
                if (isset($chunk[$i])) {
                    $out[] = $chunk[$i];
                }
            }
        }
        for ($i = 0; $i < $eccLen; $i++) {
            foreach ($eccBlocks as $chunk) {
                if (isset($chunk[$i])) {
                    $out[] = $chunk[$i];
                }
            }
        }

        return $out;
    }

    private static function gfInit(): void
    {
        if (self::$gfExp !== null) {
            return;
        }
        self::$gfExp = array_fill(0, 512, 0);
        self::$gfLog = array_fill(0, 256, 0);
        $x = 1;
        for ($i = 0; $i < 255; $i++) {
            self::$gfExp[$i] = $x;
            self::$gfLog[$x] = $i;
            $x <<= 1;
            if ($x & 0x100) {
                $x ^= 0x11D;
            }
        }
        for ($i = 255; $i < 512; $i++) {
            self::$gfExp[$i] = self::$gfExp[$i - 255];
        }
    }

    private static function gfMul(int $a, int $b): int
    {
        if ($a === 0 || $b === 0) {
            return 0;
        }
        self::gfInit();

        return self::$gfExp[self::$gfLog[$a] + self::$gfLog[$b]];
    }

    private static function rsDivisor(int $degree): array
    {
        self::gfInit();
        $result = array_fill(0, $degree, 0);
        $result[$degree - 1] = 1;
        $root = 1;
        for ($i = 0; $i < $degree; $i++) {
            for ($j = 0; $j < $degree; $j++) {
                $result[$j] = self::gfMul($result[$j], $root);
                if ($j + 1 < $degree) {
                    $result[$j] ^= $result[$j + 1];
                }
            }
            $root = self::gfMul($root, 0x02);
        }

        return $result;
    }

    private static function rsRemainder(array $data, array $divisor): array
    {
        $result = array_fill(0, count($divisor), 0);
        foreach ($data as $byte) {
            $factor = $byte ^ array_shift($result);
            $result[] = 0;
            foreach ($divisor as $i => $coef) {
                $result[$i] ^= self::gfMul($coef, $factor);
            }
        }

        return $result;
    }

    private static function formatBits(string $level, int $mask): int
    {
        $data = (self::FORMAT_BITS[$level] << 3) | $mask;
        $rem = $data;
        for ($i = 0; $i < 10; $i++) {
            $rem = ($rem << 1) ^ ((($rem >> 9) & 1) * 0x537);
        }

        return (($data << 10) | $rem) ^ 0x5412;
    }

    private static function bit(int $value, int $index): bool
    {
        return (($value >> $index) & 1) === 1;
    }

    /** @return array<int, int> */
    private static function alignmentPositions(int $version): array
    {
        if ($version === 1) {
            return [];
        }
        $num = intdiv($version, 7) + 2;
        $step = $version === 32 ? 26 : (int) (ceil(($version * 4 + 4) / ($num * 2 - 2)) * 2);
        $result = [6];
        for ($i = $num - 1, $pos = $version * 4 + 10; $i >= 1; $i--, $pos -= $step) {
            array_splice($result, 1, 0, [$pos]);
        }

        return $result;
    }

    private static function draw(int $version, array $codewords, string $level, int $mask): array
    {
        $size = self::size($version);
        $m = [];
        $fn = [];
        for ($y = 0; $y < $size; $y++) {
            $m[$y] = array_fill(0, $size, false);
            $fn[$y] = array_fill(0, $size, false);
        }

        foreach ([[3, 3], [$size - 4, 3], [3, $size - 4]] as [$cx, $cy]) {
            for ($dy = -4; $dy <= 4; $dy++) {
                for ($dx = -4; $dx <= 4; $dx++) {
                    $x = $cx + $dx;
                    $y = $cy + $dy;
                    if ($x < 0 || $y < 0 || $x >= $size || $y >= $size) {
                        continue;
                    }
                    $dist = max(abs($dx), abs($dy));
                    $m[$y][$x] = $dist !== 2 && $dist !== 4;
                    $fn[$y][$x] = true;
                }
            }
        }

        for ($i = 0; $i < $size; $i++) {
            if (! $fn[6][$i]) {
                $m[6][$i] = $i % 2 === 0;
                $fn[6][$i] = true;
            }
            if (! $fn[$i][6]) {
                $m[$i][6] = $i % 2 === 0;
                $fn[$i][6] = true;
            }
        }

        $positions = self::alignmentPositions($version);
        $count = count($positions);
        for ($i = 0; $i < $count; $i++) {
            for ($j = 0; $j < $count; $j++) {
                $cx = $positions[$i];
                $cy = $positions[$j];
                if (($cx === 6 && $cy === 6) || ($cx === 6 && $cy === $size - 7) || ($cx === $size - 7 && $cy === 6)) {
                    continue;
                }
                for ($dy = -2; $dy <= 2; $dy++) {
                    for ($dx = -2; $dx <= 2; $dx++) {
                        $m[$cy + $dy][$cx + $dx] = max(abs($dx), abs($dy)) !== 1;
                        $fn[$cy + $dy][$cx + $dx] = true;
                    }
                }
            }
        }

        // Reserve the format areas before the data goes in.
        self::drawFormat($m, $fn, $size, self::formatBits($level, 0));

        if ($version >= 7) {
            $rem = $version;
            for ($i = 0; $i < 12; $i++) {
                $rem = ($rem << 1) ^ ((($rem >> 11) & 1) * 0x1F25);
            }
            $bits = ($version << 12) | $rem;
            for ($i = 0; $i < 18; $i++) {
                $dark = self::bit($bits, $i);
                $a = $size - 11 + $i % 3;
                $b = intdiv($i, 3);
                $m[$b][$a] = $dark;
                $fn[$b][$a] = true;
                $m[$a][$b] = $dark;
                $fn[$a][$b] = true;
            }
        }

        $totalBits = count($codewords) * 8;
        $i = 0;
        for ($right = $size - 1; $right >= 1; $right -= 2) {
            if ($right === 6) {
                $right = 5;
            }
            for ($vert = 0; $vert < $size; $vert++) {
                for ($j = 0; $j < 2; $j++) {
                    $x = $right - $j;
                    $upward = (($right + 1) & 2) === 0;
                    $y = $upward ? $size - 1 - $vert : $vert;
                    if (! $fn[$y][$x] && $i < $totalBits) {
                        $m[$y][$x] = (($codewords[$i >> 3] >> (7 - ($i & 7))) & 1) === 1;
                        $i++;
                    }
                }
            }
        }

        for ($y = 0; $y < $size; $y++) {
            for ($x = 0; $x < $size; $x++) {
                if (! $fn[$y][$x] && self::maskHit($mask, $x, $y)) {
                    $m[$y][$x] = ! $m[$y][$x];
                }
            }
        }

        self::drawFormat($m, $fn, $size, self::formatBits($level, $mask));

        return $m;
    }

    private static function drawFormat(array &$m, array &$fn, int $size, int $bits): void
    {
        for ($i = 0; $i <= 5; $i++) {
            self::setModule($m, $fn, 8, $i, self::bit($bits, $i));
        }
        self::setModule($m, $fn, 8, 7, self::bit($bits, 6));
        self::setModule($m, $fn, 8, 8, self::bit($bits, 7));
        self::setModule($m, $fn, 7, 8, self::bit($bits, 8));
        for ($i = 9; $i < 15; $i++) {
            self::setModule($m, $fn, 14 - $i, 8, self::bit($bits, $i));
        }

        for ($i = 0; $i < 8; $i++) {
            self::setModule($m, $fn, $size - 1 - $i, 8, self::bit($bits, $i));
        }
        for ($i = 8; $i < 15; $i++) {
            self::setModule($m, $fn, 8, $size - 15 + $i, self::bit($bits, $i));
        }
        self::setModule($m, $fn, 8, $size - 8, true);
    }

    private static function setModule(array &$m, array &$fn, int $x, int $y, bool $dark): void
    {
        $m[$y][$x] = $dark;
        $fn[$y][$x] = true;
    }

    private static function maskHit(int $mask, int $x, int $y): bool
    {
        switch ($mask) {
            case 0: return ($x + $y) % 2 === 0;
            case 1: return $y % 2 === 0;
            case 2: return $x % 3 === 0;
            case 3: return ($x + $y) % 3 === 0;
            case 4: return (intdiv($x, 3) + intdiv($y, 2)) % 2 === 0;
            case 5: return (($x * $y) % 2) + (($x * $y) % 3) === 0;
            case 6: return ((($x * $y) % 2) + (($x * $y) % 3)) % 2 === 0;
            default: return ((($x + $y) % 2) + (($x * $y) % 3)) % 2 === 0;
        }
    }

    private static function penalty(array $m): int
    {
        $size = count($m);
        $penalty = 0;

        for ($y = 0; $y < $size; $y++) {
            $run = 1;
            for ($x = 1; $x < $size; $x++) {
                if ($m[$y][$x] === $m[$y][$x - 1]) {
                    $run++;
                } else {
                    if ($run >= 5) {
                        $penalty += 3 + ($run - 5);
                    }
                    $run = 1;
                }
            }
            if ($run >= 5) {
                $penalty += 3 + ($run - 5);
            }
        }

        for ($x = 0; $x < $size; $x++) {
            $run = 1;
            for ($y = 1; $y < $size; $y++) {
                if ($m[$y][$x] === $m[$y - 1][$x]) {
                    $run++;
                } else {
                    if ($run >= 5) {
                        $penalty += 3 + ($run - 5);
                    }
                    $run = 1;
                }
            }
            if ($run >= 5) {
                $penalty += 3 + ($run - 5);
            }
        }

        for ($y = 0; $y < $size - 1; $y++) {
            for ($x = 0; $x < $size - 1; $x++) {
                $c = $m[$y][$x];
                if ($c === $m[$y][$x + 1] && $c === $m[$y + 1][$x] && $c === $m[$y + 1][$x + 1]) {
                    $penalty += 3;
                }
            }
        }

        $finderA = [true, false, true, true, true, false, true, false, false, false, false];
        $finderB = [false, false, false, false, true, false, true, true, true, false, true];
        foreach ([false, true] as $transposed) {
            for ($y = 0; $y < $size; $y++) {
                for ($x = 0; $x + 11 <= $size; $x++) {
                    $a = true;
                    $b = true;
                    for ($k = 0; $k < 11; $k++) {
                        $cell = $transposed ? $m[$x + $k][$y] : $m[$y][$x + $k];
                        if ($cell !== $finderA[$k]) {
                            $a = false;
                        }
                        if ($cell !== $finderB[$k]) {
                            $b = false;
                        }
                        if (! $a && ! $b) {
                            break;
                        }
                    }
                    if ($a || $b) {
                        $penalty += 40;
                    }
                }
            }
        }

        $dark = 0;
        foreach ($m as $row) {
            foreach ($row as $cell) {
                if ($cell) {
                    $dark++;
                }
            }
        }
        $total = $size * $size;
        $k = (int) ceil(abs($dark * 20 - $total * 10) / $total) - 1;
        if ($k > 0) {
            $penalty += $k * 10;
        }

        return $penalty;
    }
}
