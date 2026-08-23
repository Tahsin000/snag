# Changelog

All notable changes to `snag` are documented here.

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added

- Support for Laravel 9 and Laravel 10 alongside 11, 12 and 13. One codebase covers the whole range; there are no per-version implementations.
- `phpunit9.xml.dist`, the PHPUnit 9 configuration used by the Laravel 9 and 10 lanes (PHPUnit 9 does not understand the `<source>` element or the `cacheDirectory` attribute).
- CI matrix covering Laravel 9 through 13, each lane installing its own dependency set and running both `--prefer-lowest` and `--prefer-stable`.

### Changed

- Lowered the PHP requirement to `^8.1` and widened every `illuminate/*` constraint to `^9.0|^10.0|^11.0|^12.0|^13.0`, so installing the package never forces an unrelated framework or PHP upgrade.
- Widened the development requirements to `orchestra/testbench ^7.0|^8.0|^9.0|^10.0|^11.0` and `phpunit/phpunit ^9.6|^10.5|^11.0|^12.0`.
- `Feedback` declares its casts through the `$casts` property rather than the `casts()` method, which only exists from Laravel 11. Behaviour is identical on every supported version.
- The three DTOs mark their properties `readonly` individually instead of using a `readonly class` declaration, which is PHP 8.2+. Immutability is unchanged.
- Migration publishing falls back to `publishes()` on Laravel 9 and 10, which lack `publishesMigrations()`. The published file keeps its original name there instead of gaining a fresh timestamp; it migrates correctly either way.
- The feedback type radios no longer use the `@checked` Blade directive, which was added in Laravel 9.24, so the declared `^9.0` constraint is honest.
- Test method names are `test_`-prefixed so the same suite runs under PHPUnit 9 through 12. The `#[Test]` attributes are retained.

## [0.1.0] - 2026-08-22

First public release.

### Added

- Feedback widget for Laravel Blade applications, built with Blade, CSS and vanilla JavaScript only. One-line integration through `@include('snag::widget')`.
- Edge tab launcher: a slim vertical tab flush against the viewport edge, with the label set vertically. It occupies only its own edge, so it does not collide with a chat bubble parked in a corner. Positions: `middle-right` (default), `middle-left`, `bottom-right`, `bottom-left`.
- Full-height side panel opening on the same edge as the tab, becoming a bottom sheet below 560px, so the layout stays anchored at every viewport size.
- Crop tool: the user drags a box around the part of the page that is wrong, and only that region is rendered, attached and previewed. It renders the DOM to a canvas through a vendored html2canvas (MIT) fetched lazily on first use and served from `GET {prefix}/html2canvas.js` — **no screen-sharing permission is ever requested**, and the whole step is optional.
- `widget.color` accepts an accent hex color; the button's text color is derived from it for contrast. Invalid values are discarded rather than injected into the page.
- Database persistence with a publishable migration and no foreign keys to host application tables.
- Configurable feedback types, stored as `VARCHAR` so new categories need no migration.
- Allowlisted page context collection: URL, title, route name, user agent and viewport, each individually switchable.
- `ActorResolver` contract with a duck-typed `DefaultActorResolver`, so authenticated and guest feedback both work without coupling to any user model.
- `FeedbackRepository` contract with an Eloquent implementation.
- Optional image attachments stored under generated UUID paths through Laravel's filesystem.
- `FeedbackSubmitted` event dispatched after persistence.
- Dual HTML and JSON responses, with the form degrading to a normal POST when JavaScript is unavailable.
- CSRF protection and configurable rate limiting (`throttle:10,1` by default). The asset route is deliberately kept outside that throttle.
- Global enable/disable switch; disabled installations render nothing and answer `404`.
- Publishable configuration, migrations, views and assets.
- CSS custom property theming scoped to `.snag-root`, with light, dark and automatic themes.
- `SuggestionProvider` contract plus `NullSuggestionProvider` as a reserved extension point.
- Test suite running on Orchestra Testbench across Laravel 11, 12 and 13.

[Unreleased]: https://github.com/Tahsin000/snag/compare/v0.1.0...HEAD
[0.1.0]: https://github.com/Tahsin000/snag/releases/tag/v0.1.0
