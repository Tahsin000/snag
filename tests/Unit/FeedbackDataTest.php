<?php

declare(strict_types=1);

namespace Tahsin000\Snag\Tests\Unit;

use PHPUnit\Framework\Attributes\Test;
use Tahsin000\Snag\Data\FeedbackContextData;
use Tahsin000\Snag\Data\FeedbackData;
use Tahsin000\Snag\Models\Feedback;
use Tahsin000\Snag\Tests\TestCase;

final class FeedbackDataTest extends TestCase
{
    #[Test]
    public function test_it_builds_from_an_array_and_defaults_the_status(): void
    {
        $data = FeedbackData::fromArray(['type' => 'bug', 'message' => 'Broken']);

        $this->assertSame('bug', $data->type);
        $this->assertSame('Broken', $data->message);
        $this->assertSame(Feedback::STATUS_NEW, $data->status);
        $this->assertSame([], $data->metadata);
    }

    #[Test]
    public function test_it_nulls_optional_fields_when_no_context_was_collected(): void
    {
        $attributes = FeedbackData::fromArray(['type' => 'help', 'message' => 'Hi'])->toArray();

        $this->assertNull($attributes['page_url']);
        $this->assertNull($attributes['page_title']);
        $this->assertNull($attributes['route_name']);
        $this->assertNull($attributes['user_agent']);
        $this->assertNull($attributes['context']);
        $this->assertNull($attributes['metadata']);
    }

    #[Test]
    public function test_it_flattens_context_into_columns_and_a_json_blob(): void
    {
        $data = FeedbackData::fromArray(
            ['type' => 'bug', 'message' => 'Broken'],
            new FeedbackContextData(
                pageUrl: 'https://example.test/profile',
                pageTitle: 'Profile',
                routeName: 'profile.edit',
                userAgent: 'PHPUnit',
                viewportWidth: 1440,
                viewportHeight: 900,
            ),
        );

        $attributes = $data->toArray();

        $this->assertSame('https://example.test/profile', $attributes['page_url']);
        $this->assertSame('Profile', $attributes['page_title']);
        $this->assertSame('profile.edit', $attributes['route_name']);
        $this->assertSame('PHPUnit', $attributes['user_agent']);
        $this->assertSame([
            'url' => 'https://example.test/profile',
            'title' => 'Profile',
            'route' => 'profile.edit',
            'viewport' => ['width' => 1440, 'height' => 900],
        ], $attributes['context']);
    }
}
