<?php

namespace Tests\Feature;

use Tests\TestCase;

class FoundationTest extends TestCase
{
    public function test_public_shell_is_arabic_and_links_the_manifest(): void
    {
        $this->withoutVite()->get(route('home'))
            ->assertOk()
            ->assertSee('lang="ar" dir="rtl"', false)
            ->assertSee('دِرع')
            ->assertSee('/manifest.webmanifest');

        $manifest = json_decode(file_get_contents(public_path('manifest.webmanifest')), true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame('rtl', $manifest['dir']);
        $this->assertSame('/', $manifest['start_url']);
    }
}
