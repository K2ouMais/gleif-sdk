<?php

declare(strict_types=1);

namespace K2ouMais\Gleif\Requests\Regions;

use K2ouMais\Gleif\Requests\PaginatedRequest;
use Saloon\Enums\Method;

class AllRegions extends PaginatedRequest
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/v1/regions';
    }
}
