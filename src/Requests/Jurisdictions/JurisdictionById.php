<?php

declare(strict_types=1);

namespace K2ouMais\Gleif\Requests\Jurisdictions;

use K2ouMais\Gleif\Requests\ByIdRequest;

class JurisdictionById extends ByIdRequest
{
    protected function endpointTemplate(): string
    {
        return '/v1/jurisdictions/{id}';
    }
}
