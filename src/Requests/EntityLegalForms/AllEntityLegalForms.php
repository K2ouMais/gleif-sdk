<?php

declare(strict_types=1);

namespace K2ouMais\Gleif\Requests\EntityLegalForms;

use K2ouMais\Gleif\Requests\PaginatedRequest;
use Saloon\Enums\Method;

class AllEntityLegalForms extends PaginatedRequest
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/v1/entity-legal-forms';
    }
}
