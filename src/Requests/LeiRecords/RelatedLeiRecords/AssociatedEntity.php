<?php

declare(strict_types=1);

namespace K2ouMais\Gleif\Requests\LeiRecords\RelatedLeiRecords;

use K2ouMais\Gleif\Requests\ByIdRequest;

class AssociatedEntity extends ByIdRequest
{
    protected function endpointTemplate(): string
    {
        return '/v1/lei-records/{id}/associated-entity';
    }
}
