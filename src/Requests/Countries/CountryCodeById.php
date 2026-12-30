<?php

declare(strict_types=1);

namespace K2ouMais\Gleif\Requests\Countries;

use K2ouMais\Gleif\Requests\ByIdRequest;

class CountryCodeById extends ByIdRequest
{
    protected function endpointTemplate(): string
    {
        return '/v1/countries/{id}';
    }
}
