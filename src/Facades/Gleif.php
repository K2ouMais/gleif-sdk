<?php

declare(strict_types=1);

namespace K2ouMais\Gleif\Facades;

use Illuminate\Support\Facades\Facade;
use K2ouMais\Gleif\GleifApi;

/**
 * @see GleifApi
 *
 * @method static \K2ouMais\Gleif\Responses\GleifResponse sendAsGleifResponse(\Saloon\Http\Request $request, ?\Saloon\Http\Faking\MockClient $mockClient = null, ?callable $handleRetry = null)
 * @method static \Generator<int, \K2ouMais\Gleif\Responses\GleifResponse> paginate(\K2ouMais\Gleif\Requests\PaginatedRequest $request, ?int $maxPages = null)
 */
class Gleif extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return GleifApi::class;
    }
}
