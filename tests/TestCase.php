<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Tests\Concerns\BuildsAccessMatrix;
use Tests\Concerns\CreatesUsers;

abstract class TestCase extends BaseTestCase
{
    use BuildsAccessMatrix, CreatesUsers;

    protected function setUp(): void
    {
        parent::setUp();

        // Os testes não dependem do build do frontend (manifest do Vite).
        $this->withoutVite();
    }
}
