<?php

declare(strict_types=1);

namespace Tahsin000\Snag\Tests\Feature;

use Illuminate\Support\ServiceProvider;
use PHPUnit\Framework\Attributes\Test;
use Tahsin000\Snag\SnagServiceProvider;
use Tahsin000\Snag\Models\Feedback;
use Tahsin000\Snag\Tests\TestCase;

final class FeedbackConfigurationTest extends TestCase
{
    #[Test]
    public function test_the_config_tag_publishes_the_configuration_file(): void
    {
        $paths = ServiceProvider::pathsToPublish(
            SnagServiceProvider::class,
            'snag-config',
        );

        $this->assertCount(1, $paths);
        $this->assertStringEndsWith('snag.php', (string) array_key_first($paths));
        $this->assertStringEndsWith('snag.php', (string) reset($paths));
    }

    #[Test]
    public function test_the_migrations_tag_publishes_the_migration_directory(): void
    {
        $paths = ServiceProvider::pathsToPublish(
            SnagServiceProvider::class,
            'snag-migrations',
        );

        $this->assertNotEmpty($paths);
        $this->assertStringContainsString('migrations', (string) array_key_first($paths));
    }

    #[Test]
    public function test_the_views_tag_publishes_into_the_vendor_view_directory(): void
    {
        $paths = ServiceProvider::pathsToPublish(
            SnagServiceProvider::class,
            'snag-views',
        );

        $this->assertNotEmpty($paths);
        $this->assertStringContainsString(
            'views/vendor/snag',
            str_replace('\\', '/', (string) reset($paths)),
        );
    }

    #[Test]
    public function test_the_endpoint_returns_404_when_the_package_is_disabled(): void
    {
        config(['snag.enabled' => false]);

        $this->post($this->submitUrl(), $this->payload())->assertNotFound();

        $this->assertSame(0, Feedback::query()->count());
    }

    #[Test]
    public function test_the_widget_renders_nothing_when_the_package_is_disabled(): void
    {
        config(['snag.enabled' => false]);

        $this->assertSame('', trim($this->renderWidget()));
    }

    #[Test]
    public function test_custom_feedback_types_are_accepted_without_a_migration(): void
    {
        config(['snag.types' => ['billing' => 'Billing problem']]);

        $this->post($this->submitUrl(), $this->payload(['type' => 'billing']))
            ->assertRedirect();

        $this->assertSame('billing', Feedback::query()->sole()->type);
    }

    private function renderWidget(): string
    {
        return (string) view('snag::widget')->render();
    }
}
