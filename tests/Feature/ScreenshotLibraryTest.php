<?php

declare(strict_types=1);

namespace Tahsin000\Snag\Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Tahsin000\Snag\Support\FeedbackManager;
use Tahsin000\Snag\Tests\TestCase;

final class ScreenshotLibraryTest extends TestCase
{
    #[Test]
    public function test_it_serves_the_vendored_library(): void
    {
        $response = $this->get(route('snag.screenshot-library'));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/javascript; charset=utf-8');

        // Read the body through the response's own file handle rather than
        // TestResponse::streamedContent(), which only learned to accept a
        // BinaryFileResponse in Laravel 12.
        $this->assertInstanceOf(BinaryFileResponse::class, $response->baseResponse);
        $this->assertStringContainsString(
            'html2canvas',
            (string) $response->baseResponse->getFile()->getContent(),
        );
    }

    #[Test]
    public function test_it_is_cacheable(): void
    {
        $response = $this->get(route('snag.screenshot-library'));

        $this->assertStringContainsString('max-age=31536000', (string) $response->headers->get('cache-control'));
        $this->assertNotEmpty($response->headers->get('etag'));
    }

    #[Test]
    public function test_it_answers_404_while_the_package_is_disabled(): void
    {
        config(['snag.enabled' => false]);

        $this->get(route('snag.screenshot-library'))->assertNotFound();
    }

    /**
     * The submission endpoint is throttled; serving a static asset through the
     * same limiter would start answering 429 after a handful of page loads.
     */
    #[Test]
    public function test_it_does_not_share_the_submission_throttle(): void
    {
        config(['snag.route.middleware' => ['web', 'throttle:1,1']]);

        for ($attempt = 0; $attempt < 3; $attempt++) {
            $this->get(route('snag.screenshot-library'))->assertOk();
        }
    }

    #[Test]
    public function test_the_widget_points_at_the_package_route_by_default(): void
    {
        $url = $this->app->make(FeedbackManager::class)->screenshotLibraryUrl();

        $this->assertSame(route('snag.screenshot-library'), $url);
    }

    #[Test]
    public function test_the_library_url_can_be_overridden(): void
    {
        config(['snag.widget.screenshot_library_url' => 'https://cdn.example.com/html2canvas.js']);

        $this->assertSame(
            'https://cdn.example.com/html2canvas.js',
            $this->app->make(FeedbackManager::class)->screenshotLibraryUrl(),
        );
    }
}
