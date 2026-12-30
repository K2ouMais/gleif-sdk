<?php

declare(strict_types=1);

namespace K2ouMais\Gleif\Requests\LeiIssuers;

use K2ouMais\Gleif\Requests\ByIdRequest;

class LeiIssuerJurisdictionById extends ByIdRequest
{
    protected function endpointTemplate(): string
    {
        return '/v1/lei-issuers/{id}/jurisdictions';
    }
}
