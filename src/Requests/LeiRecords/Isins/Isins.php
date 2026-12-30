<?php

declare(strict_types=1);

namespace K2ouMais\Gleif\Requests\LeiRecords\Isins;

use K2ouMais\Gleif\Requests\ByIdRequest;

class Isins extends ByIdRequest
{
    protected function endpointTemplate(): string
    {
        return '/v1/lei-records/{id}/isins';
    }
}
