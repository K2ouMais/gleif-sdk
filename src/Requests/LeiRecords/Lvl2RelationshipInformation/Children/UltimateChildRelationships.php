<?php

declare(strict_types=1);

namespace K2ouMais\Gleif\Requests\LeiRecords\Lvl2RelationshipInformation\Children;

use K2ouMais\Gleif\Requests\ByIdRequest;

class UltimateChildRelationships extends ByIdRequest
{
    protected function endpointTemplate(): string
    {
        return '/v1/lei-records/{id}/ultimate-child-relationships';
    }
}
