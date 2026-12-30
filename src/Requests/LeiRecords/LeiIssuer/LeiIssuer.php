<?php

declare(strict_types=1);

namespace K2ouMais\Gleif\Requests\LeiRecords\LeiIssuer;

use K2ouMais\Gleif\Requests\ByIdRequest;

class LeiIssuer extends ByIdRequest
{
    protected function endpointTemplate(): string
    {
        return '/v1/lei-records/{id}/lei-issuer';
    }
}
