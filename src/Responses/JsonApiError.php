<?php

declare(strict_types=1);

namespace K2ouMais\Gleif\Responses;

final class JsonApiError
{
    /**
     * @param  array<string, mixed>  $source
     * @param  array<string, mixed>  $meta
     */
    public function __construct(
        public readonly ?string $id,
        public readonly ?string $status,
        public readonly ?string $code,
        public readonly ?string $title,
        public readonly ?string $detail,
        public readonly array $source = [],
        public readonly array $meta = [],
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $source = $data['source'] ?? [];
        $meta = $data['meta'] ?? [];

        return new self(
            id: isset($data['id']) ? (string) $data['id'] : null,
            status: isset($data['status']) ? (string) $data['status'] : null,
            code: isset($data['code']) ? (string) $data['code'] : null,
            title: isset($data['title']) ? (string) $data['title'] : null,
            detail: isset($data['detail']) ? (string) $data['detail'] : null,
            source: is_array($source) ? $source : [],
            meta: is_array($meta) ? $meta : [],
        );
    }
}
