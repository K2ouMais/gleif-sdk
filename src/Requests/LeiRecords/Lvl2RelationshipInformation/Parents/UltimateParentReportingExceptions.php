<?php

declare(strict_types=1);

namespace K2ouMais\Gleif\Requests\LeiRecords\Lvl2RelationshipInformation\Parents;

use K2ouMais\Gleif\Requests\ByIdRequest;

class UltimateParentReportingExceptions extends ByIdRequest
{
    protected function endpointTemplate(): string
    {
        return '/v1/lei-records/{id}/ultimate-parent-reporting-exception';
    }
}
