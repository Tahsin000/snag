<?php

declare(strict_types=1);

namespace Tahsin000\Snag\Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use Tahsin000\Snag\Models\Feedback;
use Tahsin000\Snag\Tests\TestCase;

/**
 * Prefix and middleware are read while routes are being registered, so they
 * are exercised in a dedicated application instance.
 */
final class CustomRoutePrefixTest extends TestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('snag.route.prefix', 'support/feedback');
        $app['config']->set('snag.route.middleware', ['web']);
    }

    #[Test]
    public function test_the_endpoint_moves_with_the_configured_prefix(): void
    {
        $this->assertSame('/support/feedback', route('snag.submit', absolute: false));

        $this->post('/support/feedback', $this->payload())->assertRedirect();

        $this->assertSame(1, Feedback::query()->count());
    }

    #[Test]
    public function test_the_default_prefix_no_longer_answers(): void
    {
        $this->post('/_snag', $this->payload())->assertNotFound();
    }
}
