<?php

namespace Tests\Unit;

use App\Support\MapsLink;
use PHPUnit\Framework\TestCase;

class MapsLinkTest extends TestCase
{
    public function test_parses_common_shapes(): void
    {
        $e = ['31.090873', '31.246981'];
        foreach ([
            'https://www.google.com/maps/place/Tera/@31.090873,31.246981,17z/data=!3m1',
            'https://www.google.com/maps/place/x/data=!4m2!3d31.090873!4d31.246981',
            'https://www.google.com/maps?q=31.090873,31.246981',
            'https://maps.google.com/?ll=31.090873,31.246981&z=15',
            'https://www.google.com/maps/search/?api=1&query=31.090873%2C31.246981',
            '31.090873, 31.246981',
            "\u{200F}31.090873،\u{200E} 31.246981",
            '٣١٫٠٩٠٨٧٣، ٣١٫٢٤٦٩٨١',
        ] as $in) {
            $this->assertSame($e, MapsLink::parse($in), $in);
        }
        $this->assertNull(MapsLink::parse('مفيش هنا حاجة'));
        $this->assertNull(MapsLink::parse('99.5, 200.5'));
    }
}
