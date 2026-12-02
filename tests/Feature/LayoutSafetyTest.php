<?php

namespace Tests\Feature;

use Tests\TestCase;

class LayoutSafetyTest extends TestCase
{
    public function test_no_view_pushes_content_offscreen_with_negative_offsets(): void
    {
        // left:-9999px in an RTL page makes the document thousands of pixels
        // wide on phones, which squeezed the order page to a narrow column.
        $dir = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(resource_path('views')));
        foreach ($dir as $file) {
            if ($file->isFile() && str_ends_with($file->getFilename(), '.blade.php')) {
                $this->assertDoesNotMatchRegularExpression('/(left|right)\s*:\s*-\d{4,}px/', file_get_contents($file->getPathname()), $file->getFilename());
            }
        }
        $this->assertStringContainsString('.hp-field', file_get_contents(public_path('css/app.css')));
    }
}
