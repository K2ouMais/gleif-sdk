<?php

declare(strict_types=1);

namespace K2ouMais\Gleif\Requests\RegistrationAuthorities;

use K2ouMais\Gleif\Requests\ByIdRequest;

class RegistrationAuthorityById extends ByIdRequest
{
    protected function endpointTemplate(): string
    {
        return '/v1/registration-authorities/{id}';
    }
}
