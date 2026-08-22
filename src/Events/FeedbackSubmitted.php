<?php

declare(strict_types=1);

namespace Tahsin000\Snag\Events;

use Tahsin000\Snag\Models\Feedback;

/**
 * Dispatched after feedback has been persisted.
 *
 * Integrations (email, Slack, GitHub, Jira, webhooks) belong in listeners for
 * this event, never inside the submission action.
 *
 * Deliberately free of the Dispatchable trait: that lives in
 * illuminate/foundation, which this package does not depend on.
 */
final class FeedbackSubmitted
{
    public function __construct(public readonly Feedback $feedback) {}
}
