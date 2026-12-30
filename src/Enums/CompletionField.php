<?php

declare(strict_types=1);

namespace K2ouMais\Gleif\Enums;

enum CompletionField: string
{
    case Fulltext = 'fulltext';
    case Owns = 'owns';
    case OwnedBy = 'ownedBy';
    case EntityLegalName = 'entity.legalName';
}
