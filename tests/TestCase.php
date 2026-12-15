<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Layout memakai @vite. Tanpa ini, tes gagal ("Vite manifest not found")
        // kecuali "npm run build" sudah dijalankan. Tes tidak perlu CSS/JS asli.
        $this->withoutVite();
    }
}
