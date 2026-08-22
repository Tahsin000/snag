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
final readonly class FeedbackContextData
{
    public function __construct(
        public ?string $pageUrl = null,
        public ?string $pageTitle = null,
        public ?string $routeName = null,
        public ?string $userAgent = null,
        public ?int $viewportWidth = null,
        public ?int $viewportHeight = null,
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
