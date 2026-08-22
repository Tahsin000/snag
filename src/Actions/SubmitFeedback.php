<?php

declare(strict_types=1);

namespace Tahsin000\Snag\Actions;

use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Tahsin000\Snag\Contracts\ActorResolver;
use Tahsin000\Snag\Contracts\FeedbackRepository;
use Tahsin000\Snag\Data\FeedbackData;
use Tahsin000\Snag\Events\FeedbackSubmitted;
use Tahsin000\Snag\Models\Feedback;
use Tahsin000\Snag\Support\AttachmentStorage;

/**
 * The single place where a feedback submission happens.
 *
 * Controllers stay thin; integrations listen to FeedbackSubmitted rather than
 * being wired in here.
 */
final class SubmitFeedback
{
    public function __construct(
        private readonly FeedbackRepository $repository,
        private readonly ActorResolver $actorResolver,
        private readonly AttachmentStorage $attachments,
        private readonly Dispatcher $events,
    ) {}

    public function execute(
        Request $request,
        FeedbackData $data,
        ?UploadedFile $attachment = null,
    ): Feedback {
        $actor = $this->actorResolver->resolve($request);

        $storedAttachment = $this->attachments->store($attachment);

        $feedback = $this->repository->create($data, $actor, $storedAttachment);

        $this->events->dispatch(new FeedbackSubmitted($feedback));

        return $feedback;
    }
}
