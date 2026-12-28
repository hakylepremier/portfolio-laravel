<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Previews are kept in files. Tests keep them in memory.
        config(['cache.stores.file.driver' => 'array']);
    }
}
