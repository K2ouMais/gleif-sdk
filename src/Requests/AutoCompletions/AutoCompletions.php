<?php

declare(strict_types=1);

namespace K2ouMais\Gleif\Requests\AutoCompletions;

use K2ouMais\Gleif\Enums\CompletionField;
use K2ouMais\Gleif\Requests\CompletionRequest;

class AutoCompletions extends CompletionRequest
{
    public function resolveEndpoint(): string
    {
        return '/v1/autocompletions';
    }

    /**
     * @return array<int, CompletionField>
     */
    protected function allowedFields(): array
    {
        return [
            CompletionField::Fulltext,
            CompletionField::Owns,
            CompletionField::OwnedBy,
        ];
    }
}
