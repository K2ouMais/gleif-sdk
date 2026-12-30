<?php

declare(strict_types=1);

namespace K2ouMais\Gleif\Requests\LeiRecords\Lvl1Information;

use K2ouMais\Gleif\Requests\ByIdRequest;

class LeiRecordById extends ByIdRequest
{
    protected function endpointTemplate(): string
    {
        return '/v1/lei-records/{id}';
    }
}
