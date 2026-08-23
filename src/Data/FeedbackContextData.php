<?php

declare(strict_types=1);

namespace Tahsin000\Snag\Data;

/**
 * Allowlisted page context.
 *
 * Only the properties declared here are ever persisted. The package never
 * captures form values, cookies, tokens, session contents or the request
 * payload.
 */
final class FeedbackContextData
{
    /**
     * Properties are marked readonly individually rather than through a
     * `readonly class` declaration, which is PHP 8.2+. The guarantee is the
     * same and the package still installs on PHP 8.1 (Laravel 9/10).
     */
    public function __construct(
        public readonly ?string $pageUrl = null,
        public readonly ?string $pageTitle = null,
        public readonly ?string $routeName = null,
        public readonly ?string $userAgent = null,
        public readonly ?int $viewportWidth = null,
        public readonly ?int $viewportHeight = null,
    ) {}

    /**
     * The JSON blob stored in the `context` column. Null values are dropped so
     * disabled context options leave no empty keys behind.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $context = array_filter([
            'url' => $this->pageUrl,
            'title' => $this->pageTitle,
            'route' => $this->routeName,
        ], static fn ($value): bool => $value !== null);

        if ($this->viewportWidth !== null || $this->viewportHeight !== null) {
            $context['viewport'] = array_filter([
                'width' => $this->viewportWidth,
                'height' => $this->viewportHeight,
            ], static fn ($value): bool => $value !== null);
        }

        return $context;
    }

    public function isEmpty(): bool
    {
        return $this->toArray() === [] && $this->userAgent === null;
    }
}
