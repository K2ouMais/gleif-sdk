# Changelog

All notable changes to `gleif-sdk` will be documented in this file.

## 1.1.0 - 2026-12-30

### Added

- PHP 8.3 support and Laravel 12 support alongside Laravel 13
- Filter, sort, include and sparse fieldset support for paginated requests
- `GleifResponse`, `Pagination` and `JsonApiError` response helpers
- `GleifApi::sendAsGleifResponse()` and `GleifApi::paginate()` pagination iterator
- `CompletionField` enum and validation for completion requests
- Retry policy that only retries connection errors, 408, 429 and 5xx responses
- Configurable `retry_interval`, `use_exponential_backoff` and `throw_on_max_tries` options
- Validation for timeouts, retry settings and the base URL
- URL encoding for resource IDs in by-ID requests
- Recorded Saloon fixtures for all endpoint groups and error responses
- Expanded unit, feature and fixture tests
- `SECURITY.md` and `CONTRIBUTING.md`
- CI matrix for PHP 8.3–8.6 and Laravel 12–13, pinned GitHub Actions, dependency caching and concurrency controls

### Changed

- Minimum PHP version lowered from 8.4 to 8.3
- Shared `ByIdRequest` and `CompletionRequest` base classes reduce request duplication
- Versioned `User-Agent` header
- `packageConfig()` no longer relies on the `config()` helper being available
- Updated README, UPGRADING and issue templates
- Updated Dependabot grouping and GitHub Actions versions

### Fixed

- Retries no longer repeat client errors such as 401, 403 and 404
- Invalid timeout and retry configuration values now throw an `InvalidArgumentException`
- Resource IDs are URL encoded to prevent path and query injection
- Standalone usage no longer fails when Laravel is loaded without a booted config repository

## 1.0.0 - 2026-12-11

### Added

- Laravel 13 support
- PHP 8.6 support (tested on PHP 8.4, 8.5 and 8.6)
- `Gleif` facade and container binding for `GleifApi`
- Configurable connect timeout, request timeout and retry attempts
- JSON:API `Accept` header and package user agent
- Pagination validation for GLEIF's page size and result limits
- Unit tests for all request endpoints and query parameters
- Tests for config, facade, container binding and error handling
- Recorded Saloon fixtures and a separate live API integration test suite
- PHPStan/Larastan, Dependabot and an integration test workflow

### Changed

- Upgraded from Saloon 2 to Saloon 4 (`saloonphp/saloon`)
- Upgraded the test stack to Pest 5 and Testbench 11
- The package now requires PHP 8.4+ and Laravel 13
- Empty registration agent filters are no longer sent

### Removed

- Laravel 10 and 11 support
- PHP 8.1, 8.2 and 8.3 support
- The unused `database/factories` autoload entry

## 0.5.5 - 2023-03-25

This is the initial release of the GLEIF-SDK for PHP.
