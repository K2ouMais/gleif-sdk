<?php

declare(strict_types=1);

namespace K2ouMais\Gleif;

use Saloon\Http\Connector;
use Saloon\Traits\Plugins\HasTimeout;

class GleifApi extends Connector
{
    use HasTimeout;

    protected int $connectTimeout;

    protected int $requestTimeout;

    public function __construct(
        protected ?string $baseUrl = null,
        ?int $connectTimeout = null,
        ?int $requestTimeout = null,
        ?int $tries = null,
    ) {
        $this->connectTimeout = $connectTimeout ?? (int) $this->packageConfig('gleif-sdk.gleif-api.connect_timeout', 10);
        $this->requestTimeout = $requestTimeout ?? (int) $this->packageConfig('gleif-sdk.gleif-api.request_timeout', 30);
        $this->tries = $tries ?? (int) $this->packageConfig('gleif-sdk.gleif-api.tries', 1);
    }

    public function resolveBaseUrl(): string
    {
        $baseUrl = $this->baseUrl ?? $this->packageConfig('gleif-sdk.gleif-api.url', 'https://api.gleif.org/api');

        return rtrim((string) $baseUrl, '/');
    }

    /**
     * @return array<string, string>
     */
    protected function defaultHeaders(): array
    {
        return [
            'Accept' => 'application/vnd.api+json',
            'User-Agent' => 'k2oumais/gleif-sdk',
        ];
    }

    protected function packageConfig(string $key, mixed $default = null): mixed
    {
        return function_exists('config') ? config($key, $default) : $default;
    }
}
