# Contributing

Thanks for considering a contribution to `gleif-sdk`.

## Development setup

1. Fork the repository and create a feature branch from `main`.
2. Install dependencies:

   ```bash
   composer install
   ```

3. Make your changes and add or update tests and fixtures where appropriate.

## Quality checks

Before opening a pull request, run:

```bash
composer test
composer analyse
vendor/bin/pint --test
composer validate --strict
```

The project supports PHP 8.3+ and Laravel 12 and 13. Please keep changes backwards compatible where possible.

## Pull requests

- Keep pull requests focused and describe the motivation and behaviour changes.
- Add tests for new features and bug fixes.
- Update the README, CHANGELOG and UPGRADING files when relevant.
- Make sure all CI checks pass.
