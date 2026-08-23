<?php

declare(strict_types=1);

namespace Tahsin000\Snag\Tests\Unit;

use PHPUnit\Framework\Attributes\Test;
use Tahsin000\Snag\Contracts\FeedbackRepository;
use Tahsin000\Snag\Data\ActorData;
use Tahsin000\Snag\Data\FeedbackContextData;
use Tahsin000\Snag\Data\FeedbackData;
use Tahsin000\Snag\Models\Feedback;
use Tahsin000\Snag\Repositories\EloquentFeedbackRepository;
use Tahsin000\Snag\Tests\TestCase;

final class EloquentFeedbackRepositoryTest extends TestCase
{
    #[Test]
    public function test_the_contract_resolves_to_the_eloquent_implementation(): void
    {
        $this->assertInstanceOf(
            EloquentFeedbackRepository::class,
            $this->app->make(FeedbackRepository::class),
        );
    }

    #[Test]
    public function test_it_persists_every_column_and_casts_json_back_to_arrays(): void
    {
        $feedback = $this->app->make(FeedbackRepository::class)->create(
            new FeedbackData(
                type: 'bug',
                message: 'Export button does nothing.',
                context: new FeedbackContextData(
                    pageUrl: 'https://example.test/reports',
                    pageTitle: 'Reports',
                    routeName: 'reports.index',
                    userAgent: 'PHPUnit/1.0',
                    viewportWidth: 1280,
                    viewportHeight: 720,
                ),
            ),
            new ActorData(type: 'participant', id: '9', name: 'Ada', email: 'ada@example.test', metadata: ['cohort' => 'spring']),
            ['disk' => 'local', 'path' => 'feedback/2026/08/uuid.png'],
        );

        $fresh = Feedback::query()->findOrFail($feedback->getKey());

        $this->assertSame('bug', $fresh->type);
        $this->assertSame('new', $fresh->status);
        $this->assertSame('Export button does nothing.', $fresh->message);
        $this->assertSame('participant', $fresh->actor_type);
        $this->assertSame('9', $fresh->actor_id);
        $this->assertSame('Ada', $fresh->actor_name);
        $this->assertSame('ada@example.test', $fresh->actor_email);
        $this->assertSame('https://example.test/reports', $fresh->page_url);
        $this->assertSame('Reports', $fresh->page_title);
        $this->assertSame('reports.index', $fresh->route_name);
        $this->assertSame('PHPUnit/1.0', $fresh->user_agent);
        $this->assertSame('local', $fresh->attachment_disk);
        $this->assertSame('feedback/2026/08/uuid.png', $fresh->attachment_path);
        $this->assertIsArray($fresh->context);
        $this->assertSame(1280, $fresh->context['viewport']['width']);
        $this->assertIsArray($fresh->metadata);
        $this->assertSame(['cohort' => 'spring'], $fresh->metadata['actor']);
        $this->assertTrue($fresh->hasAttachment());
        $this->assertFalse($fresh->isFromGuest());
    }

    #[Test]
    public function test_it_stores_guest_feedback_without_actor_columns(): void
    {
        $feedback = $this->app->make(FeedbackRepository::class)->create(
            new FeedbackData(type: 'general', message: 'Nice work.'),
        );

        $this->assertNull($feedback->actor_type);
        $this->assertNull($feedback->actor_id);
        $this->assertTrue($feedback->refresh()->isFromGuest());
    }

    #[Test]
    public function test_it_truncates_values_that_would_overflow_varchar_columns(): void
    {
        $feedback = $this->app->make(FeedbackRepository::class)->create(
            new FeedbackData(
                type: 'bug',
                message: 'Broken',
                context: new FeedbackContextData(pageTitle: str_repeat('x', 400)),
            ),
            new ActorData(name: str_repeat('y', 400)),
        );

        $this->assertSame(255, mb_strlen((string) $feedback->page_title));
        $this->assertSame(255, mb_strlen((string) $feedback->actor_name));
    }

    #[Test]
    public function test_it_honours_a_custom_table_name(): void
    {
        config(['snag.table' => 'app_feedback']);

        $this->assertSame('app_feedback', (new Feedback)->getTable());
    }
}
