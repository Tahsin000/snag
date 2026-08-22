<?php

declare(strict_types=1);

namespace Tahsin000\Snag\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Tahsin000\Snag\SnagServiceProvider;

abstract class TestCase extends Orchestra
{
    /**
     * @return array<int, class-string>
     */
    protected function getPackageProviders($app): array
    {
        return [SnagServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('database.default', 'testing');
        $app['config']->set('database.connections.testing', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);
    }

    protected function defineDatabaseMigrations(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
    }

    /**
     * A minimal valid submission payload.
     *
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    protected function payload(array $overrides = []): array
    {
        return array_merge([
            'type' => 'bug',
            'message' => 'The export button does nothing when I click it.',
        ], $overrides);
    }

    protected function submitUrl(): string
    {
        return '/'.trim((string) config('snag.route.prefix'), '/');
    }
}
