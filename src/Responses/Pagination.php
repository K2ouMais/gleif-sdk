<?php

declare(strict_types=1);

namespace K2ouMais\Gleif\Responses;

final class Pagination
{
    public function __construct(
        public readonly int $currentPage,
        public readonly int $perPage,
        public readonly ?int $from,
        public readonly ?int $to,
        public readonly int $total,
        public readonly int $lastPage,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            currentPage: (int) ($data['currentPage'] ?? 1),
            perPage: (int) ($data['perPage'] ?? 0),
            from: isset($data['from']) ? (int) $data['from'] : null,
            to: isset($data['to']) ? (int) $data['to'] : null,
            total: (int) ($data['total'] ?? 0),
            lastPage: (int) ($data['lastPage'] ?? 1),
        );
    }

    public function hasMorePages(): bool
    {
        return $this->currentPage < $this->lastPage;
    }

    public function nextPage(): ?int
    {
        return $this->hasMorePages() ? $this->currentPage + 1 : null;
    }
}
