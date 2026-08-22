# Contributing

Thanks for helping out.

## Getting started

```bash
git clone https://github.com/tahsin000/snag.git
cd snag
composer install
vendor/bin/phpunit
```

## Ground rules

The package's value is its portability. A pull request will be declined if it:

- references a host application class (`App\Models\*`, `App\Services\*`, a `Participant`/`Customer` model, …);
- adds a frontend framework, build step, CDN request or npm dependency;
- creates a foreign key to a table the package does not own;
- puts a closure in the config file (it must survive `config:cache`);
- collects anything outside the documented context allowlist;
- uses `{!! !!}` on user-supplied content.

## Code style

- PSR-4 and PSR-12.
- `declare(strict_types=1)` in every PHP file.
- `final` unless extension is a deliberate part of the design.
- `readonly` DTOs.
- Constructor injection over facades and global helpers in the business layer.
- New abstractions only at real portability boundaries.

## Tests

Every change needs a test. Feature tests run through Orchestra Testbench so the package behaves as if installed in a real Laravel application.

```bash
vendor/bin/phpunit
composer validate --strict
```

Both must pass before a release.

## Reporting bugs

Include the Laravel version, PHP version, database driver, and a minimal reproduction. For security issues see [SECURITY.md](SECURITY.md) instead.
