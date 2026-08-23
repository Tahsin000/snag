<?php

declare(strict_types=1);

namespace Tahsin000\Snag\Tests\Feature;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use PHPUnit\Framework\Attributes\Test;
use Tahsin000\Snag\Contracts\ActorResolver;
use Tahsin000\Snag\Contracts\FeedbackRepository;
use Tahsin000\Snag\Contracts\SuggestionProvider;
use Tahsin000\Snag\SnagServiceProvider;
use Tahsin000\Snag\Resolvers\DefaultActorResolver;
use Tahsin000\Snag\Suggestions\NullSuggestionProvider;
use Tahsin000\Snag\Tests\TestCase;

final class ServiceProviderTest extends TestCase
{
    #[Test]
    public function test_the_provider_is_registered(): void
    {
        $this->assertArrayHasKey(
            SnagServiceProvider::class,
            $this->app->getLoadedProviders(),
        );
    }

    #[Test]
    public function test_the_default_configuration_works_without_publishing(): void
    {
        $this->assertTrue(config('snag.enabled'));
        $this->assertSame('feedback', config('snag.table'));
        $this->assertSame('_snag', config('snag.route.prefix'));
        $this->assertSame(['web', 'throttle:10,1'], config('snag.route.middleware'));
        $this->assertSame(
            ['bug', 'suggestion', 'help', 'general'],
            array_keys(config('snag.types')),
        );
    }

    #[Test]
    public function test_the_contracts_resolve_to_their_default_implementations(): void
    {
        $this->assertInstanceOf(DefaultActorResolver::class, $this->app->make(ActorResolver::class));
        $this->assertInstanceOf(NullSuggestionProvider::class, $this->app->make(SuggestionProvider::class));
        $this->assertNotNull($this->app->make(FeedbackRepository::class));
    }

    #[Test]
    public function test_the_null_suggestion_provider_returns_nothing(): void
    {
        $this->assertSame([], $this->app->make(SuggestionProvider::class)->suggest(
            new \Tahsin000\Snag\Data\FeedbackData(type: 'bug', message: 'x'),
        ));
    }

    #[Test]
    public function test_the_package_views_are_registered(): void
    {
        $this->assertTrue(View::exists('snag::widget'));
        $this->assertTrue(View::exists('snag::partials.styles'));
        $this->assertTrue(View::exists('snag::partials.scripts'));
        $this->assertTrue(View::exists('snag::components.form'));
        $this->assertTrue(View::exists('snag::components.launcher'));
    }

    #[Test]
    public function test_the_submission_route_is_registered_with_the_configured_prefix_and_middleware(): void
    {
        $route = Route::getRoutes()->getByName('snag.submit');

        $this->assertNotNull($route);
        $this->assertSame('_snag', $route->uri());
        $this->assertSame(['POST'], array_values(array_diff($route->methods(), ['HEAD'])));
        $this->assertContains('web', $route->gatherMiddleware());
        $this->assertContains('throttle:10,1', $route->gatherMiddleware());
    }

    #[Test]
    public function test_the_publish_groups_are_declared(): void
    {
        $groups = SnagServiceProvider::$publishGroups;

        $this->assertArrayHasKey('snag-config', $groups);
        $this->assertArrayHasKey('snag-migrations', $groups);
        $this->assertArrayHasKey('snag-views', $groups);
    }
}
