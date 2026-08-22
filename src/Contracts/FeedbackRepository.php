<?php

declare(strict_types=1);

namespace Tahsin000\Snag\Contracts;

use Tahsin000\Snag\Data\ActorData;
use Tahsin000\Snag\Data\FeedbackData;
use Tahsin000\Snag\Models\Feedback;

/**
 * Persistence boundary.
 *
 * Swapping the binding lets an application store feedback somewhere other
 * than the local database (a remote API, a queue, another connection)
 * without touching the submission action.
 */
interface FeedbackRepository
{
    /**
     * @param  array{disk: string, path: string}|null  $attachment
     */
    public function create(
        FeedbackData $data,
        ?ActorData $actor = null,
        ?array $attachment = null,
    ): Feedback;
}
