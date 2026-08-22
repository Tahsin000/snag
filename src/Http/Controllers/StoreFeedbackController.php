<?php

declare(strict_types=1);

namespace Tahsin000\Snag\Http\Controllers;

use Illuminate\Contracts\Config\Repository as Config;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Routing\Redirector;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Tahsin000\Snag\Actions\SubmitFeedback;
use Tahsin000\Snag\Data\FeedbackData;
use Tahsin000\Snag\Http\Requests\StoreFeedbackRequest;
use Tahsin000\Snag\Support\ContextCollector;

/**
 * Thin HTTP entry point: validate, map to a DTO, hand off to the action,
 * answer in whichever format the caller asked for.
 */
final class StoreFeedbackController
{
    public function __invoke(
        Request $request,
        StoreFeedbackRequest $validator,
        SubmitFeedback $action,
        ContextCollector $collector,
        Config $config,
        Redirector $redirector,
    ): JsonResponse|RedirectResponse {
        if (! (bool) $config->get('snag.enabled', true)) {
            // 404 rather than 403: a disabled package should not advertise
            // that the endpoint exists at all.
            throw new NotFoundHttpException;
        }

        $validated = $validator->validate($request);

        $data = FeedbackData::fromArray($validated, $collector->collect($request));

        $attachment = $request->file('attachment');

        $feedback = $action->execute(
            $request,
            $data,
            $attachment instanceof UploadedFile ? $attachment : null,
        );

        $message = (string) $config->get('snag.widget.success_message');

        if ($request->expectsJson()) {
            return new JsonResponse([
                'success' => true,
                'message' => $message,
                'id' => $feedback->getKey(),
            ], JsonResponse::HTTP_CREATED);
        }

        return $redirector->back()->with('snag_success', $message);
    }
}
