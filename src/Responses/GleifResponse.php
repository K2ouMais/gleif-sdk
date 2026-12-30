<?php

declare(strict_types=1);

namespace K2ouMais\Gleif\Responses;

use Saloon\Http\Response;

final class GleifResponse
{
    public function __construct(private readonly Response $response) {}

    public static function from(Response $response): self
    {
        return new self($response);
    }

    public function raw(): Response
    {
        return $this->response;
    }

    public function status(): int
    {
        return $this->response->status();
    }

    public function successful(): bool
    {
        return $this->response->successful();
    }

    public function failed(): bool
    {
        return $this->response->failed();
    }

    public function json(string|int|null $key = null, mixed $default = null): mixed
    {
        return $this->response->json($key, $default);
    }

    public function body(): string
    {
        return $this->response->body();
    }

    public function throw(): static
    {
        $this->response->throw();

        return $this;
    }

    /**
     * @return array<int|string, mixed>
     */
    public function data(): array
    {
        $data = $this->response->json('data');

        return is_array($data) ? $data : [];
    }

    /**
     * @return array<string, mixed>
     */
    public function meta(): array
    {
        $meta = $this->response->json('meta');

        return is_array($meta) ? $meta : [];
    }

    /**
     * @return array<string, mixed>
     */
    public function links(): array
    {
        $links = $this->response->json('links');

        return is_array($links) ? $links : [];
    }

    public function pagination(): ?Pagination
    {
        $pagination = $this->response->json('meta.pagination');

        return is_array($pagination) ? Pagination::fromArray($pagination) : null;
    }

    /**
     * @return array<int, JsonApiError>
     */
    public function errors(): array
    {
        $errors = $this->response->json('errors');

        if (! is_array($errors)) {
            return [];
        }

        $result = [];

        foreach ($errors as $error) {
            if (is_array($error)) {
                $result[] = JsonApiError::fromArray($error);
            }
        }

        return $result;
    }

    public function hasErrors(): bool
    {
        return $this->errors() !== [];
    }
}
