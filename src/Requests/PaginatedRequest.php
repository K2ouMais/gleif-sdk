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

    public function __construct(int $pageSize = 100, int $pageNumber = 1)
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

        $this->pageSize = $pageSize;
        $this->pageNumber = $pageNumber;
    }

    /**
     * @return array<string, int>
     */
    protected function defaultQuery(): array
    {
        return [
            'page[size]' => $this->pageSize,
            'page[number]' => $this->pageNumber,
        ];
    }
}
