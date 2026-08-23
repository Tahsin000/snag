<?php

declare(strict_types=1);

namespace Tahsin000\Snag;

use Illuminate\Support\ServiceProvider;
use Tahsin000\Snag\Contracts\ActorResolver;
use Tahsin000\Snag\Contracts\FeedbackRepository;
use Tahsin000\Snag\Contracts\SuggestionProvider;
use Tahsin000\Snag\Repositories\EloquentFeedbackRepository;
use Tahsin000\Snag\Support\FeedbackManager;

final class SnagServiceProvider extends ServiceProvider
{
    /**
     * Register package bindings and merge the default configuration.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/snag.php',
            'snag'
        );

        $this->app->bind(FeedbackRepository::class, EloquentFeedbackRepository::class);

        // Resolved lazily so runtime and test-time configuration changes are
        // honoured. Reading config() during register() would freeze the value.
        $this->app->bind(
            ActorResolver::class,
            static fn ($app) => $app->make(
                (string) $app['config']->get('snag.actor_resolver')
            )
        );

        $this->app->bind(
            SuggestionProvider::class,
            static fn ($app) => $app->make(
                (string) $app['config']->get('snag.suggestion_provider')
            )
        );

        $this->app->singleton(FeedbackManager::class);
    }

    /**
     * Register routes, views and publishable resources.
     */
    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'snag');

        if (! $this->app->runningInConsole()) {
            return;
        }

        $this->publishes([
            __DIR__.'/../config/snag.php' => $this->app->configPath('snag.php'),
        ], 'snag-config');

        $migrations = [
            __DIR__.'/../database/migrations' => $this->app->databasePath('migrations'),
        ];

        // publishesMigrations() rewrites the published filename with a fresh
        // timestamp, and only exists from Laravel 11. Older versions copy the
        // file verbatim, which still migrates correctly: the stub name sorts
        // first and the table has no foreign keys to order against.
        if (method_exists($this, 'publishesMigrations')) {
            $this->publishesMigrations($migrations, 'snag-migrations');
        } else {
            $this->publishes($migrations, 'snag-migrations');
        }

        $this->publishes([
            __DIR__.'/../resources/views' => $this->app->resourcePath('views/vendor/snag'),
        ], 'snag-views');

        // Optional: the crop tool's library is served through a package route
        // by default, so publishing it is only for applications that would
        // rather hand the file to their own web server or CDN.
        $this->publishes([
            __DIR__.'/../resources/js' => $this->app->publicPath('vendor/snag'),
        ], 'snag-assets');
    }
}
