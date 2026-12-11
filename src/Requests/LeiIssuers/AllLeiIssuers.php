<?php

declare(strict_types=1);

namespace K2ouMais\Gleif\Requests\LeiIssuers;

use K2ouMais\Gleif\Requests\PaginatedRequest;
use Saloon\Enums\Method;

class AllLeiIssuers extends PaginatedRequest
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/v1/lei-issuers';
    }
}
