# Upgrading

## Upgrading from 1.0 to 1.1

Version 1.1 is backwards compatible with 1.0. No code changes are required.

### Requirements

- PHP 8.3 or newer (previously 8.4 or newer)
- Laravel 12 or 13
- Saloon 4

Laravel 11 is end-of-life and is not supported.

### Configuration

The config file gained three optional options:

```php
return [
    'gleif-api' => [
        'url' => env('GLEIF_API_URL', 'https://api.gleif.org/api'),
        'connect_timeout' => env('GLEIF_API_CONNECT_TIMEOUT', 10),
        'request_timeout' => env('GLEIF_API_REQUEST_TIMEOUT', 30),
        'tries' => env('GLEIF_API_TRIES', 1),
        'retry_interval' => env('GLEIF_API_RETRY_INTERVAL', 100),
        'use_exponential_backoff' => env('GLEIF_API_USE_EXPONENTIAL_BACKOFF', true),
        'throw_on_max_tries' => env('GLEIF_API_THROW_ON_MAX_TRIES', true),
    ],
];
```

Republish the config file if you have published it before, or add the new keys manually. Existing keys keep their names and defaults.

### Retry behaviour

When `tries` is greater than 1, only connection errors, HTTP `408`, HTTP `429` and HTTP `5xx` responses are retried. Client errors such as `401`, `403` and `404` are no longer retried. `retry_interval` is in milliseconds and defaults to 100. `throw_on_max_tries` defaults to `true`, preserving the previous behaviour of throwing after all retries are exhausted.

### New features

- Paginated requests accept `filters`, `sort`, `include` and `fields` arguments.
- `GleifResponse`, `Pagination` and `JsonApiError` provide typed access to JSON:API responses.
- `GleifApi::sendAsGleifResponse()` and `GleifApi::paginate()` are available.
- `CompletionField` enum can be used instead of string field names.
- Resource IDs are URL encoded before being added to request paths.

## Upgrading from 0.x to 1.0

Version 1.0 modernises the package for Laravel 13, PHP 8.4+ and Saloon 4.

### Requirements

- PHP 8.4 or newer
- Laravel 13
- Saloon 4 (`saloonphp/saloon`)

If your application still runs Laravel 10 or 11, PHP 8.1–8.3, or Saloon 2, stay on the `0.5.x` release line.

### Composer dependency

The Saloon package changed its name. Replace a direct dependency on `sammyjo20/saloon` with:

```bash
composer require saloonphp/saloon:^4.0
```

The package itself now requires `saloonphp/saloon:^4.0`.

### Facade

The `Gleif` facade was previously advertised in `composer.json` but the class did not exist. It is now implemented:

```php
use K2ouMais\Gleif\Facades\Gleif;

Gleif::send(new AllLeiRecords())->json();
```

`GleifApi` is also registered as a singleton in the container.

### Configuration

The config file gained timeout and retry options:

```php
return [
    'gleif-api' => [
        'url' => env('GLEIF_API_URL', 'https://api.gleif.org/api'),
        'connect_timeout' => env('GLEIF_API_CONNECT_TIMEOUT', 10),
        'request_timeout' => env('GLEIF_API_REQUEST_TIMEOUT', 30),
        'tries' => env('GLEIF_API_TRIES', 1),
    ],
];
```

Republish the config file if you have published it before.

### Pagination

Pagination is now validated before a request is sent:

- `page[size]` must be between 1 and 200
- `page[number]` must be at least 1
- `page[size] * page[number]` must not exceed 10,000

Invalid values throw an `InvalidArgumentException`.

The registration agents endpoint is not paginated by the GLEIF API. `AllRegistrationAgents` now omits its empty `filter[leiIssuer]` and `filter[lei]` parameters from the query string.

### Testing

The main test suite no longer calls the live GLEIF API. Recorded Saloon fixtures are used instead. Live integration tests are available through:

```bash
composer test-integration
```
