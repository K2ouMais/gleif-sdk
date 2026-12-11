<?php

declare(strict_types=1);

namespace K2ouMais\Gleif\Tests;

use K2ouMais\Gleif\GleifServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            GleifServiceProvider::class,
        ];
    }
}
