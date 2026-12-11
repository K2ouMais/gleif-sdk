<?php

declare(strict_types=1);

namespace K2ouMais\Gleif\Facades;

use Illuminate\Support\Facades\Facade;
use K2ouMais\Gleif\GleifApi;

/**
 * @see GleifApi
 */
class Gleif extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return GleifApi::class;
    }
}
