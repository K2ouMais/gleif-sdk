<?php

declare(strict_types=1);

namespace K2ouMais\Gleif\Requests\RegistrationAgents;

use K2ouMais\Gleif\Requests\ByIdRequest;

class RegistrationAgentById extends ByIdRequest
{
    protected function endpointTemplate(): string
    {
        return '/v1/registration-agents/{id}';
    }
}
