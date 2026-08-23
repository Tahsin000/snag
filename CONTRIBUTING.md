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
- `readonly` DTOs — per-property, not `readonly class`, which is PHP 8.2+ and the package supports 8.1.
- Nothing newer than the oldest supported Laravel (9.0) or PHP (8.1). If an API exists only from Laravel 11, either use the older equivalent or guard it with `method_exists`. Prefer the older API: a guard is only justified when there is no common surface.
- Constructor injection over facades and global helpers in the business layer.
- New abstractions only at real portability boundaries.

## Tests

Every change needs a test. Feature tests run through Orchestra Testbench so the package behaves as if installed in a real Laravel application.

```bash
vendor/bin/phpunit
composer validate --strict
```

Both must pass before a release.

### Naming

Name test methods `test_*` **and** keep the `#[Test]` attribute. PHPUnit 9 — which the Laravel 9 lane is pinned to by Testbench 7 — ignores attributes and matches on the name; PHPUnit 10+ reads the attribute. Never use `/** @test */`: it was removed in PHPUnit 12.

### Running an older lane

Testbench selects the Laravel branch, because `laravel/framework` replaces `illuminate/*`:

```bash
# Laravel 9 — needs PHP 8.1 or 8.2; Laravel 9 is not PHP 8.4-clean
composer update -W "orchestra/testbench:^7.0" "phpunit/phpunit:^9.6"
vendor/bin/phpunit -c phpunit9.xml.dist
```

Only the Laravel 9 and 10 lanes use `phpunit9.xml.dist`; the rest use `phpunit.xml.dist`. Keep the two files in step.

`config.audit.block-insecure` is `false` in `composer.json` on purpose: the Laravel 9, 10 and 11 branches carry advisories that will never be patched, and Composer 2.9 otherwise refuses to resolve them at all, which would make those lanes impossible to install. It is a development-time setting — `config` in a library only applies when this repository is the root project, so it has no effect on applications that install the package.

## Reporting bugs

Include the Laravel version, PHP version, database driver, and a minimal reproduction. For security issues see [SECURITY.md](SECURITY.md) instead.
