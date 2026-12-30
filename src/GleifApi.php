<?php

declare(strict_types=1);

namespace K2ouMais\Gleif;

use Composer\InstalledVersions;
use Generator;
use Illuminate\Container\Container;
use Illuminate\Contracts\Config\Repository;
use InvalidArgumentException;
use K2ouMais\Gleif\Requests\PaginatedRequest;
use K2ouMais\Gleif\Responses\GleifResponse;
use Saloon\Exceptions\Request\FatalRequestException;
use Saloon\Exceptions\Request\RequestException;
use Saloon\Http\Connector;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Request;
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
        ?int $retryInterval = null,
        ?bool $useExponentialBackoff = null,
        ?bool $throwOnMaxTries = null,
    ) {
        $this->connectTimeout = $this->resolveInt(
            $connectTimeout ?? $this->packageConfig('gleif-sdk.gleif-api.connect_timeout', 10),
            'connect timeout',
            1,
        );
        $this->requestTimeout = $this->resolveInt(
            $requestTimeout ?? $this->packageConfig('gleif-sdk.gleif-api.request_timeout', 30),
            'request timeout',
            1,
        );
        $this->tries = $this->resolveInt(
            $tries ?? $this->packageConfig('gleif-sdk.gleif-api.tries', 1),
            'tries',
            1,
        );
        $this->retryInterval = $this->resolveInt(
            $retryInterval ?? $this->packageConfig('gleif-sdk.gleif-api.retry_interval', 100),
            'retry interval',
            0,
        );
        $this->useExponentialBackoff = $this->resolveBool(
            $useExponentialBackoff ?? $this->packageConfig('gleif-sdk.gleif-api.use_exponential_backoff', true),
            'use exponential backoff',
        );
        $this->throwOnMaxTries = $this->resolveBool(
            $throwOnMaxTries ?? $this->packageConfig('gleif-sdk.gleif-api.throw_on_max_tries', true),
            'throw on max tries',
        );
    }

    public function resolveBaseUrl(): string
    {
        $baseUrl = $this->baseUrl ?? $this->packageConfig('gleif-sdk.gleif-api.url', 'https://api.gleif.org/api');

        if (! is_string($baseUrl)) {
            throw new InvalidArgumentException('The GLEIF API base URL must be a string.');
        }

        $baseUrl = rtrim($baseUrl, '/');

        if ($baseUrl === '') {
            throw new InvalidArgumentException('The GLEIF API base URL must not be empty.');
        }

        return $baseUrl;
    }

    /**
     * @return array<string, string>
     */
    protected function defaultHeaders(): array
    {
        return [
            'Accept' => 'application/vnd.api+json',
            'User-Agent' => $this->userAgent(),
        ];
    }

    public function handleRetry(FatalRequestException|RequestException $exception, Request $request): bool
    {
        if ($exception instanceof FatalRequestException) {
            return true;
        }

        $status = $exception->getResponse()->status();

        return $status === 408 || $status === 429 || $status >= 500;
    }

    public function sendAsGleifResponse(
        Request $request,
        ?MockClient $mockClient = null,
        ?callable $handleRetry = null,
    ): GleifResponse {
        return GleifResponse::from($this->send($request, $mockClient, $handleRetry));
    }

    /**
     * @return Generator<int, GleifResponse>
     */
    public function paginate(PaginatedRequest $request, ?int $maxPages = null): Generator
    {
        if ($maxPages !== null && $maxPages < 1) {
            throw new InvalidArgumentException('The maximum number of pages must be at least 1.');
        }

        $page = $request->pageNumber();
        $fetched = 0;

        while (true) {
            $response = $this->sendAsGleifResponse($request->withPageNumber($page));
            yield $page => $response;
            $fetched++;

            if ($maxPages !== null && $fetched >= $maxPages) {
                return;
            }

            $pagination = $response->pagination();

            if ($pagination === null || ! $pagination->hasMorePages()) {
                return;
            }

            $nextPage = $pagination->nextPage();

            if ($nextPage === null || $request->pageSize() * $nextPage > PaginatedRequest::MAX_RESULTS) {
                return;
            }

            $page = $nextPage;
        }
    }

    protected function packageConfig(string $key, mixed $default = null): mixed
    {
        $container = Container::getInstance();

        if (! $container->bound('config')) {
            return $default;
        }

        /** @var Repository $config */
        $config = $container->make('config');

        return $config->get($key, $default);
    }

    protected function userAgent(): string
    {
        $version = null;

        if (class_exists(InstalledVersions::class) && InstalledVersions::isInstalled('k2oumais/gleif-sdk')) {
            $version = InstalledVersions::getPrettyVersion('k2oumais/gleif-sdk');
        }

        return 'k2oumais/gleif-sdk'.($version !== null && $version !== '' ? '/'.$version : '');
    }

    protected function resolveInt(mixed $value, string $name, int $minimum): int
    {
        if (is_int($value)) {
            $resolved = $value;
        } elseif (is_float($value) && floor($value) === $value) {
            $resolved = (int) $value;
        } elseif (is_string($value) && preg_match('/^-?\d+$/', trim($value)) === 1) {
            $resolved = (int) trim($value);
        } else {
            throw new InvalidArgumentException("The {$name} value must be an integer.");
        }

        if ($resolved < $minimum) {
            throw new InvalidArgumentException("The {$name} value must be at least {$minimum}.");
        }

        return $resolved;
    }

    protected function resolveBool(mixed $value, string $name): bool
    {
        if (is_bool($value)) {
            return $value;
        }

        if (is_int($value) && ($value === 0 || $value === 1)) {
            return (bool) $value;
        }

        if (is_string($value)) {
            $normalized = strtolower(trim($value));

            if (in_array($normalized, ['1', 'true', 'yes', 'on'], true)) {
                return true;
            }

            if (in_array($normalized, ['0', 'false', 'no', 'off'], true)) {
                return false;
            }
        }

        throw new InvalidArgumentException("The {$name} value must be a boolean.");
    }
}
