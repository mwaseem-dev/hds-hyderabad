<?php

namespace Tests\Feature;

use Tests\TestCase;

class FaviconTest extends TestCase
{
    public function test_favicon_ico_exists_and_has_valid_binary_ico_header(): void
    {
        $path = public_path('favicon.ico');

        $this->assertFileExists($path);
        $this->assertGreaterThan(0, filesize($path));

        $handle = fopen($path, 'rb');
        $this->assertNotFalse($handle);

        $header = fread($handle, 4);
        fclose($handle);

        // ICO magic bytes: reserved (0x00, 0x00), type icon (0x01, 0x00)
        $this->assertSame("\x00\x00\x01\x00", $header);
    }

    public function test_favicon_svg_exists(): void
    {
        $path = public_path('favicon.svg');

        $this->assertFileExists($path);
        $this->assertStringContainsString('<svg', file_get_contents($path));
    }
}
