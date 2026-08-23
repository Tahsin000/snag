<?php

declare(strict_types=1);

namespace Tahsin000\Snag\Tests\Unit;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use PHPUnit\Framework\Attributes\Test;
use Tahsin000\Snag\Actions\SubmitFeedback;
use Tahsin000\Snag\Contracts\ActorResolver;
use Tahsin000\Snag\Data\ActorData;
use Tahsin000\Snag\Data\FeedbackData;
use Tahsin000\Snag\Events\FeedbackSubmitted;
use Tahsin000\Snag\Models\Feedback;
use Tahsin000\Snag\Tests\Fixtures\CustomActorResolver;
use Tahsin000\Snag\Tests\TestCase;

final class SubmitFeedbackActionTest extends TestCase
{
    #[Test]
    public function test_it_persists_and_dispatches_exactly_one_event(): void
    {
        Event::fake([FeedbackSubmitted::class]);

        $feedback = $this->app->make(SubmitFeedback::class)->execute(
            Request::create('/'),
            new FeedbackData(type: 'bug', message: 'Broken thing'),
        );

        $this->assertInstanceOf(Feedback::class, $feedback);
        $this->assertTrue($feedback->exists);

        Event::assertDispatchedTimes(FeedbackSubmitted::class, 1);
        Event::assertDispatched(
            FeedbackSubmitted::class,
            static fn (FeedbackSubmitted $event): bool => $event->feedback->is($feedback),
        );
    }

    #[Test]
    public function test_it_uses_whichever_actor_resolver_is_configured(): void
    {
        config(['snag.actor_resolver' => CustomActorResolver::class]);

        $this->assertInstanceOf(CustomActorResolver::class, $this->app->make(ActorResolver::class));

        $feedback = $this->app->make(SubmitFeedback::class)->execute(
            Request::create('/'),
            new FeedbackData(type: 'help', message: 'Need a hand'),
        );

        $this->assertSame('participant', $feedback->actor_type);
        $this->assertSame('PX-42', $feedback->actor_id);
        $this->assertSame('Ada Lovelace', $feedback->actor_name);
    }

    #[Test]
    public function test_a_null_actor_produces_guest_feedback(): void
    {
        $this->app->bind(ActorResolver::class, fn () => new class implements ActorResolver
        {
            public function resolve(Request $request): ?ActorData
            {
                return null;
            }
        });

        $feedback = $this->app->make(SubmitFeedback::class)->execute(
            Request::create('/'),
            new FeedbackData(type: 'general', message: 'Anonymous note'),
        );

        $this->assertNull($feedback->actor_id);
    }
}
