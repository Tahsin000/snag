<?php

declare(strict_types=1);

namespace Tahsin000\Snag\Tests\Feature;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\Test;
use Tahsin000\Snag\Events\FeedbackSubmitted;
use Tahsin000\Snag\Models\Feedback;
use Tahsin000\Snag\Tests\Fixtures\CustomActorResolver;
use Tahsin000\Snag\Tests\Fixtures\TestUser;
use Tahsin000\Snag\Tests\TestCase;

final class SubmitFeedbackTest extends TestCase
{
    #[Test]
    public function test_a_guest_can_submit_feedback_and_is_redirected_back(): void
    {
        $response = $this->from('/dashboard')->post($this->submitUrl(), $this->payload());

        $response->assertRedirect('/dashboard');
        $response->assertSessionHas('snag_success', 'Thank you for your feedback.');

        $feedback = Feedback::query()->sole();

        $this->assertSame('bug', $feedback->type);
        $this->assertSame('new', $feedback->status);
        $this->assertSame('The export button does nothing when I click it.', $feedback->message);
        $this->assertTrue($feedback->isFromGuest());
    }

    #[Test]
    public function test_a_json_caller_receives_a_201_payload(): void
    {
        $response = $this->postJson($this->submitUrl(), $this->payload());

        $response->assertCreated();
        $response->assertJson([
            'success' => true,
            'message' => 'Thank you for your feedback.',
        ]);

        $this->assertSame(Feedback::query()->sole()->getKey(), $response->json('id'));
    }

    #[Test]
    public function test_it_stores_the_allowlisted_page_context(): void
    {
        $this->withHeaders(['User-Agent' => 'PHPUnit Browser/1.0'])->post($this->submitUrl(), $this->payload([
            'page_url' => 'https://example.test/account/profile',
            'page_title' => 'Edit Profile',
            'route_name' => 'profile.edit',
            'viewport_width' => 1440,
            'viewport_height' => 900,
        ]));

        $feedback = Feedback::query()->sole();

        $this->assertSame('https://example.test/account/profile', $feedback->page_url);
        $this->assertSame('Edit Profile', $feedback->page_title);
        $this->assertSame('profile.edit', $feedback->route_name);
        $this->assertSame('PHPUnit Browser/1.0', $feedback->user_agent);
        $this->assertSame([
            'url' => 'https://example.test/account/profile',
            'title' => 'Edit Profile',
            'route' => 'profile.edit',
            'viewport' => ['width' => 1440, 'height' => 900],
        ], $feedback->context);
    }

    #[Test]
    public function test_it_never_stores_anything_outside_the_allowlist(): void
    {
        $this->post($this->submitUrl(), $this->payload([
            'password' => 'hunter2',
            'credit_card' => '4111111111111111',
            'session_secret' => 'nope',
        ]));

        $feedback = Feedback::query()->sole();
        $serialised = json_encode($feedback->toArray(), JSON_THROW_ON_ERROR);

        $this->assertStringNotContainsString('hunter2', $serialised);
        $this->assertStringNotContainsString('4111111111111111', $serialised);
        $this->assertStringNotContainsString('session_secret', $serialised);
    }

    #[Test]
    public function test_authenticated_actor_information_is_captured(): void
    {
        $this->createUsersTable();

        $user = TestUser::query()->create([
            'name' => 'Grace Hopper',
            'email' => 'grace@example.test',
        ]);

        $this->actingAs($user)->post($this->submitUrl(), $this->payload());

        $feedback = Feedback::query()->sole();

        $this->assertSame(TestUser::class, $feedback->actor_type);
        $this->assertSame((string) $user->getKey(), $feedback->actor_id);
        $this->assertSame('Grace Hopper', $feedback->actor_name);
        $this->assertSame('grace@example.test', $feedback->actor_email);
    }

    #[Test]
    public function test_a_custom_actor_resolver_replaces_the_default(): void
    {
        config(['snag.actor_resolver' => CustomActorResolver::class]);

        $this->post($this->submitUrl(), $this->payload());

        $feedback = Feedback::query()->sole();

        $this->assertSame('participant', $feedback->actor_type);
        $this->assertSame('PX-42', $feedback->actor_id);
        $this->assertSame('ada@example.test', $feedback->actor_email);
        $this->assertSame(['cohort' => 'spring'], $feedback->metadata['actor']);
    }

    #[Test]
    public function test_the_feedback_submitted_event_fires_once(): void
    {
        Event::fake([FeedbackSubmitted::class]);

        $this->post($this->submitUrl(), $this->payload());

        Event::assertDispatchedTimes(FeedbackSubmitted::class, 1);
    }

    #[Test]
    public function test_submissions_are_rate_limited(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->postJson($this->submitUrl(), $this->payload())->assertCreated();
        }

        $this->postJson($this->submitUrl(), $this->payload())->assertStatus(429);

        $this->assertSame(10, Feedback::query()->count());
    }

    private function createUsersTable(): void
    {
        Schema::create('test_users', function ($table): void {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('password')->nullable();
        });
    }
}
