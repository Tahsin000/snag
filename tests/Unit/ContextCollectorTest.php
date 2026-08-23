<?php

declare(strict_types=1);

namespace Tahsin000\Snag\Tests\Unit;

use Illuminate\Http\Request;
use PHPUnit\Framework\Attributes\Test;
use Tahsin000\Snag\Support\ContextCollector;
use Tahsin000\Snag\Tests\TestCase;

final class ContextCollectorTest extends TestCase
{
    #[Test]
    public function test_it_collects_only_allowlisted_keys(): void
    {
        $context = $this->collect([
            'page_url' => 'https://example.test/profile',
            'page_title' => 'Profile',
            'route_name' => 'profile.edit',
            'viewport_width' => '1440',
            'viewport_height' => '900',
            'password' => 'hunter2',
            'session_id' => 'abc',
            '_token' => 'csrf-token',
        ]);

        $this->assertSame(
            ['url', 'title', 'route', 'viewport'],
            array_keys($context->toArray()),
        );

        $this->assertSame(['width', 'height'], array_keys($context->toArray()['viewport']));
    }

    #[Test]
    public function test_each_context_option_can_be_disabled(): void
    {
        config([
            'snag.context.page_url' => false,
            'snag.context.page_title' => false,
            'snag.context.route_name' => false,
            'snag.context.user_agent' => false,
            'snag.context.viewport' => false,
        ]);

        $context = $this->collect([
            'page_url' => 'https://example.test/profile',
            'page_title' => 'Profile',
            'route_name' => 'profile.edit',
            'viewport_width' => '1440',
            'viewport_height' => '900',
        ]);

        $this->assertSame([], $context->toArray());
        $this->assertNull($context->userAgent);
        $this->assertTrue($context->isEmpty());
    }

    #[Test]
    public function test_it_rejects_non_numeric_and_out_of_range_viewports(): void
    {
        $context = $this->collect(['viewport_width' => 'DROP TABLE', 'viewport_height' => '-5']);

        $this->assertNull($context->viewportWidth);
        $this->assertNull($context->viewportHeight);
    }

    #[Test]
    public function test_it_falls_back_to_the_referer_for_the_page_url(): void
    {
        $request = Request::create('/_snag', 'POST');
        $request->headers->set('referer', 'https://example.test/dashboard');

        $context = $this->app->make(ContextCollector::class)->collect($request);

        $this->assertSame('https://example.test/dashboard', $context->pageUrl);
    }

    #[Test]
    public function test_it_truncates_an_overlong_page_title(): void
    {
        $context = $this->collect(['page_title' => str_repeat('a', 400)]);

        $this->assertSame(255, mb_strlen((string) $context->pageTitle));
    }

    /**
     * @param  array<string, mixed>  $input
     */
    private function collect(array $input): \Tahsin000\Snag\Data\FeedbackContextData
    {
        $request = Request::create('/_snag', 'POST', $input);
        $request->headers->set('User-Agent', 'PHPUnit/1.0');

        return $this->app->make(ContextCollector::class)->collect($request);
    }
}
