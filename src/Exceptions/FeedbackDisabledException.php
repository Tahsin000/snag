<?php

declare(strict_types=1);

namespace Tahsin000\Snag\Exceptions;

use RuntimeException;

/**
 * Thrown when feedback is submitted programmatically while the package is
 * disabled. The HTTP layer answers with a 404 instead of surfacing this.
 */
final class FeedbackDisabledException extends RuntimeException
{
    public static function make(): self
    {
        return new self('Snag is disabled. Set SNAG_ENABLED=true to accept submissions.');
    }
}
