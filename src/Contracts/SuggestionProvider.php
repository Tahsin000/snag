<?php

declare(strict_types=1);

namespace Tahsin000\Snag\Contracts;

use Tahsin000\Snag\Data\FeedbackData;

/**
 * Reserved extension point for "instant help" behaviour.
 *
 * Version 0.1.0 ships only NullSuggestionProvider and never calls this during
 * a submission. The interface exists so a knowledge base or AI backed
 * implementation can be added later without a breaking change.
 */
interface SuggestionProvider
{
    /**
     * @return array<int, array{title: string, url?: string, excerpt?: string}>
     */
    public function suggest(FeedbackData $feedback): array;
}
