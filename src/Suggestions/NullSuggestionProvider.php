<?php

declare(strict_types=1);

namespace Tahsin000\Snag\Suggestions;

use Tahsin000\Snag\Contracts\SuggestionProvider;
use Tahsin000\Snag\Data\FeedbackData;

final class NullSuggestionProvider implements SuggestionProvider
{
    /**
     * @return array<int, array{title: string, url?: string, excerpt?: string}>
     */
    public function suggest(FeedbackData $feedback): array
    {
        return [];
    }
}
