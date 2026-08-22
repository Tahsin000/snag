# Changelog

All notable changes to `snag` are documented here.

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added

- Crop tool: the user drags a box around the part of the page that is wrong and only that region is rendered, attached and previewed. Runs entirely in the browser through a vendored html2canvas (MIT) that is fetched lazily on first use and served from `GET {prefix}/html2canvas.js`, so nothing needs publishing.
- `widget.color` accepts an accent hex color; the button's text color is derived from it for contrast. Invalid values are discarded rather than injected.
- `widget.screenshot` and `widget.screenshot_library_url` settings, and a `snag-assets` publish tag for serving the library statically.
- `middle-right` and `middle-left` widget positions.

### Changed

- The launcher is now a slim tab flush against the viewport edge with a vertical label, instead of a floating pill. It occupies only its own edge, so it no longer collides with a chat bubble in the corner.
- The panel is a full-height drawer opening on the same edge as the launcher, and a bottom sheet below 560px. It is anchored to the viewport at every window size.
- Default position moved from `bottom-right` to `middle-right`.

### Removed

- The screen-capture flow built on `getDisplayMedia()`, along with its permission prompt and the "screen capture was skipped" notice. Reporting a typo should never require handing over a view of your screen.

### Fixed

- The panel collapsed into a narrow column at small viewport widths: the root element's `transform` made it the containing block for its own fixed-position panel. Positioning no longer uses a transform.
- Widget position tests asserted against class names that also appear in the inline stylesheet, so they passed regardless of the rendered class.

## [0.1.0]

### Added

- Initial feedback widget: floating launcher and accessible modal, built with Blade, CSS and vanilla JavaScript only.
- One-line Blade integration through `@include('snag::widget')`.
- Database persistence with a publishable migration and no foreign keys to host application tables.
- Configurable feedback types, stored as `VARCHAR` so new categories need no migration.
- Allowlisted page context collection: URL, title, route name, user agent and viewport, each individually switchable.
- `ActorResolver` contract with a duck-typed `DefaultActorResolver`, so authenticated and guest feedback both work without coupling to any user model.
- `FeedbackRepository` contract with an Eloquent implementation.
- Optional image attachments stored under generated UUID paths through Laravel's filesystem.
- `FeedbackSubmitted` event dispatched after persistence.
- Dual HTML and JSON responses, with the form degrading to a normal POST when JavaScript is unavailable.
- CSRF protection and configurable rate limiting (`throttle:10,1` by default).
- Global enable/disable switch; disabled installations render nothing and answer `404`.
- Publishable configuration, migrations and views.
- CSS custom property theming scoped to `.snag-root`, with light, dark and automatic themes.
- `SuggestionProvider` contract plus `NullSuggestionProvider` as a reserved extension point.
- Test suite running on Orchestra Testbench.

[Unreleased]: https://github.com/tahsin000/snag/compare/v0.1.0...HEAD
[0.1.0]: https://github.com/tahsin000/snag/releases/tag/v0.1.0
