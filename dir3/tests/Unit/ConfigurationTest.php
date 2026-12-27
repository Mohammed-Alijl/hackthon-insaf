<?php

namespace Tests\Unit;

use Tests\TestCase;

class ConfigurationTest extends TestCase
{
    public function test_arabic_defaults_and_runtime_timezone(): void
    {
        $this->assertSame('ar', app()->getLocale());
        $this->assertSame('en', config('app.fallback_locale'));
        $this->assertSame('Asia/Gaza', date_default_timezone_get());
    }
}
