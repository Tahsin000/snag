# Changelog

All notable changes to `snag` are documented here.

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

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
