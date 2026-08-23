<?php

declare(strict_types=1);

namespace Tahsin000\Snag\Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use Tahsin000\Snag\Models\Feedback;
use Tahsin000\Snag\Tests\TestCase;

final class FeedbackValidationTest extends TestCase
{
    #[Test]
    public function test_an_unknown_type_is_rejected(): void
    {
        $this->postJson($this->submitUrl(), $this->payload(['type' => 'not-a-type']))
            ->assertStatus(422)
            ->assertJsonValidationErrors('type');

        $this->assertNoFeedbackStored();
    }

    #[Test]
    public function test_a_missing_type_is_rejected(): void
    {
        $this->postJson($this->submitUrl(), ['message' => 'Something happened here'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('type');

        $this->assertNoFeedbackStored();
    }

    #[Test]
    public function test_an_empty_message_is_rejected(): void
    {
        $this->postJson($this->submitUrl(), $this->payload(['message' => '']))
            ->assertStatus(422)
            ->assertJsonValidationErrors('message');

        $this->assertNoFeedbackStored();
    }

    #[Test]
    public function test_a_message_below_the_minimum_length_is_rejected(): void
    {
        $this->postJson($this->submitUrl(), $this->payload(['message' => 'ab']))
            ->assertStatus(422)
            ->assertJsonValidationErrors('message');

        $this->assertNoFeedbackStored();
    }

    #[Test]
    public function test_an_oversized_message_is_rejected(): void
    {
        $this->postJson($this->submitUrl(), $this->payload(['message' => str_repeat('a', 5001)]))
            ->assertStatus(422)
            ->assertJsonValidationErrors('message');

        $this->assertNoFeedbackStored();
    }

    #[Test]
    public function test_a_message_at_the_maximum_length_is_accepted(): void
    {
        $this->postJson($this->submitUrl(), $this->payload(['message' => str_repeat('a', 5000)]))
            ->assertCreated();

        $this->assertSame(1, Feedback::query()->count());
    }

    #[Test]
    public function test_the_message_bounds_are_configurable(): void
    {
        config([
            'snag.validation.message_min' => 10,
            'snag.validation.message_max' => 20,
        ]);

        $this->postJson($this->submitUrl(), $this->payload(['message' => 'too short']))
            ->assertJsonValidationErrors('message');

        $this->postJson($this->submitUrl(), $this->payload(['message' => 'just right, ok']))
            ->assertCreated();
    }

    #[Test]
    public function test_an_oversized_page_url_is_rejected(): void
    {
        $this->postJson($this->submitUrl(), $this->payload(['page_url' => str_repeat('u', 2001)]))
            ->assertJsonValidationErrors('page_url');
    }

    #[Test]
    public function test_a_non_numeric_viewport_is_rejected(): void
    {
        $this->postJson($this->submitUrl(), $this->payload(['viewport_width' => 'wide']))
            ->assertJsonValidationErrors('viewport_width');
    }

    #[Test]
    public function test_an_html_caller_is_redirected_back_with_the_errors(): void
    {
        $this->from('/dashboard')
            ->post($this->submitUrl(), $this->payload(['message' => '']))
            ->assertRedirect('/dashboard')
            ->assertSessionHasErrors('message');

        $this->assertNoFeedbackStored();
    }

    private function assertNoFeedbackStored(): void
    {
        $this->assertSame(0, Feedback::query()->count());
    }
}
