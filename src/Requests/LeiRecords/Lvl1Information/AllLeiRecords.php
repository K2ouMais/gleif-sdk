<?php

declare(strict_types=1);

namespace K2ouMais\Gleif\Requests\LeiRecords\Lvl1Information;

use K2ouMais\Gleif\Requests\PaginatedRequest;
use Saloon\Enums\Method;

class AllLeiRecords extends PaginatedRequest
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/v1/lei-records';
    }
}
