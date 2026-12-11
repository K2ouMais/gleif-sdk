# Changelog

All notable changes to `gleif-sdk` will be documented in this file.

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
