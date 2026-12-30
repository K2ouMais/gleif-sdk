<?php

declare(strict_types=1);

namespace K2ouMais\Gleif\Requests;

use InvalidArgumentException;
use Saloon\Http\Request;

abstract class PaginatedRequest extends Request
{
    public const MAX_PAGE_SIZE = 200;

    public const MAX_RESULTS = 10_000;

    protected int $pageSize;

    protected int $pageNumber;

    /**
     * @var array<string, string>
     */
    protected array $filters;

    protected ?string $sort;

    /**
     * @var array<int, string>
     */
    protected array $include;

    /**
     * @var array<string, array<int, string>>
     */
    protected array $fields;

    /**
     * @param  array<string, scalar|array<int, scalar>>  $filters
     * @param  array<int, string>|string|null  $include
     * @param  array<string, array<int, string>|string>  $fields
     */
    public function __construct(
        int $pageSize = 100,
        int $pageNumber = 1,
        array $filters = [],
        ?string $sort = null,
        array|string|null $include = null,
        array $fields = [],
    ) {
        $this->validatePage($pageSize, $pageNumber);

        $this->pageSize = $pageSize;
        $this->pageNumber = $pageNumber;
        $this->filters = $this->normalizeFilters($filters);
        $this->sort = $this->normalizeSort($sort);
        $this->include = $this->normalizeInclude($include);
        $this->fields = $this->normalizeFields($fields);
    }

    public function pageNumber(): int
    {
        return $this->pageNumber;
    }

    public function pageSize(): int
    {
        return $this->pageSize;
    }

    public function withPageNumber(int $pageNumber): static
    {
        $this->validatePage($this->pageSize, $pageNumber);

        $clone = clone $this;
        $clone->pageNumber = $pageNumber;

        return $clone;
    }

    /**
     * @return array<string, int|string>
     */
    protected function defaultQuery(): array
    {
        $query = [
            'page[size]' => $this->pageSize,
            'page[number]' => $this->pageNumber,
        ];

        foreach ($this->filters as $key => $value) {
            $query['filter['.$key.']'] = $value;
        }

        if ($this->sort !== null) {
            $query['sort'] = $this->sort;
        }

        if ($this->include !== []) {
            $query['include'] = implode(',', $this->include);
        }

        foreach ($this->fields as $type => $fieldList) {
            $query['fields['.$type.']'] = implode(',', $fieldList);
        }

        return $query;
    }

    protected function validatePage(int $pageSize, int $pageNumber): void
    {
        if ($pageSize < 1 || $pageSize > self::MAX_PAGE_SIZE) {
            throw new InvalidArgumentException('The page size must be between 1 and 200.');
        }

        if ($pageNumber < 1) {
            throw new InvalidArgumentException('The page number must be at least 1.');
        }

        if ($pageSize * $pageNumber > self::MAX_RESULTS) {
            throw new InvalidArgumentException('The GLEIF API supports at most 10,000 results through pagination.');
        }
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, string>
     */
    protected function normalizeFilters(array $filters): array
    {
        $normalized = [];

        foreach ($filters as $key => $value) {
            if (trim($key) === '') {
                throw new InvalidArgumentException('Filter keys must be non-empty strings.');
            }

            if ($value === null) {
                continue;
            }

            if (is_array($value)) {
                $parts = [];

                foreach ($value as $item) {
                    if (! is_scalar($item)) {
                        throw new InvalidArgumentException("Filter [{$key}] values must be scalar.");
                    }

                    $parts[] = $this->stringifyScalar($item);
                }

                $normalized[$key] = implode(',', $parts);
            } elseif (is_scalar($value)) {
                $normalized[$key] = $this->stringifyScalar($value);
            } else {
                throw new InvalidArgumentException("Filter [{$key}] values must be scalar or an array of scalars.");
            }
        }

        return $normalized;
    }

    protected function normalizeSort(?string $sort): ?string
    {
        if ($sort === null) {
            return null;
        }

        $sort = trim($sort);

        if ($sort === '') {
            throw new InvalidArgumentException('The sort value must not be empty.');
        }

        return $sort;
    }

    /**
     * @param  array<int, mixed>|string|null  $include
     * @return array<int, string>
     */
    protected function normalizeInclude(array|string|null $include): array
    {
        if ($include === null) {
            return [];
        }

        $items = is_string($include) ? explode(',', $include) : $include;
        $normalized = [];

        foreach ($items as $item) {
            if (! is_string($item)) {
                throw new InvalidArgumentException('Include values must be strings.');
            }

            $item = trim($item);

            if ($item !== '') {
                $normalized[] = $item;
            }
        }

        return $normalized;
    }

    /**
     * @param  array<string, mixed>  $fields
     * @return array<string, array<int, string>>
     */
    protected function normalizeFields(array $fields): array
    {
        $normalized = [];

        foreach ($fields as $type => $fieldList) {
            if (trim($type) === '') {
                throw new InvalidArgumentException('Field resource types must be non-empty strings.');
            }

            $items = is_string($fieldList) ? explode(',', $fieldList) : $fieldList;

            if (! is_array($items)) {
                throw new InvalidArgumentException("Fields for [{$type}] must be a string or an array of strings.");
            }

            $values = [];

            foreach ($items as $item) {
                if (! is_string($item)) {
                    throw new InvalidArgumentException("Fields for [{$type}] must be strings.");
                }

                $item = trim($item);

                if ($item !== '') {
                    $values[] = $item;
                }
            }

            if ($values !== []) {
                $normalized[$type] = $values;
            }
        }

        return $normalized;
    }

    protected function stringifyScalar(bool|int|float|string $value): string
    {
        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }

        return (string) $value;
    }
}
