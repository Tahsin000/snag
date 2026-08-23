<?php

declare(strict_types=1);

namespace Tahsin000\Snag\Data;

use Tahsin000\Snag\Models\Feedback;

/**
 * The validated, transport-agnostic representation of one feedback
 * submission. Nothing framework specific leaks past this point.
 */
final class FeedbackData
{
    /**
     * Properties are marked readonly individually rather than through a
     * `readonly class` declaration, which is PHP 8.2+. The guarantee is the
     * same and the package still installs on PHP 8.1 (Laravel 9/10).
     *
     * @param  array<string, mixed>  $metadata
     */
    public function __construct(
        public readonly string $type,
        public readonly string $message,
        public readonly FeedbackContextData $context = new FeedbackContextData,
        public readonly string $status = Feedback::STATUS_NEW,
        public readonly array $metadata = [],
    ) {}

    /**
     * @param  array<string, mixed>  $attributes
     */
    public static function fromArray(array $attributes, ?FeedbackContextData $context = null): self
    {
        return new self(
            type: (string) ($attributes['type'] ?? ''),
            message: (string) ($attributes['message'] ?? ''),
            context: $context ?? new FeedbackContextData,
            status: (string) ($attributes['status'] ?? Feedback::STATUS_NEW),
            metadata: (array) ($attributes['metadata'] ?? []),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'type' => $this->type,
            'status' => $this->status,
            'message' => $this->message,
            'page_url' => $this->context->pageUrl,
            'page_title' => $this->context->pageTitle,
            'route_name' => $this->context->routeName,
            'user_agent' => $this->context->userAgent,
            'context' => $this->context->toArray() ?: null,
            'metadata' => $this->metadata ?: null,
        ];
    }
}
