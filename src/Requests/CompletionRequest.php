<?php

declare(strict_types=1);

namespace K2ouMais\Gleif\Requests;

use InvalidArgumentException;
use K2ouMais\Gleif\Enums\CompletionField;
use Saloon\Enums\Method;
use Saloon\Http\Request;

abstract class CompletionRequest extends Request
{
    protected Method $method = Method::GET;

    protected string $search;

    protected string $field;

    public function __construct(string $search, string|CompletionField $field = CompletionField::Fulltext)
    {
        if (trim($search) === '') {
            throw new InvalidArgumentException('The search query must not be empty.');
        }

        $fieldValue = $field instanceof CompletionField ? $field->value : $field;
        $allowedFields = array_map(
            static fn (CompletionField $allowed): string => $allowed->value,
            $this->allowedFields(),
        );

        if (! in_array($fieldValue, $allowedFields, true)) {
            throw new InvalidArgumentException(
                "The field [{$fieldValue}] is not supported. Allowed fields: ".implode(', ', $allowedFields).'.',
            );
        }

        $this->search = $search;
        $this->field = $fieldValue;
    }

    /**
     * @return array<int, CompletionField>
     */
    abstract protected function allowedFields(): array;

    /**
     * @return array<string, string>
     */
    protected function defaultQuery(): array
    {
        return [
            'q' => $this->search,
            'field' => $this->field,
        ];
    }
}
