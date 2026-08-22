<?php

declare(strict_types=1);

namespace Tahsin000\Snag\Support;

use Illuminate\Contracts\Config\Repository as Config;
use Illuminate\Http\Request;
use Tahsin000\Snag\Data\FeedbackContextData;

/**
 * Builds the page context from an allowlist.
 *
 * Client supplied values are trusted only for what the server cannot know
 * (document title, viewport). Everything else is taken from the request
 * itself. Nothing outside the allowlist is ever read.
 */
final class ContextCollector
{
    private const MAX_URL = 2000;

    private const MAX_TITLE = 255;

    private const MAX_USER_AGENT = 1000;

    public function __construct(private readonly Config $config) {}

    public function collect(Request $request): FeedbackContextData
    {
        return new FeedbackContextData(
            pageUrl: $this->enabled('page_url') ? $this->pageUrl($request) : null,
            pageTitle: $this->enabled('page_title') ? $this->pageTitle($request) : null,
            routeName: $this->enabled('route_name') ? $this->routeName($request) : null,
            userAgent: $this->enabled('user_agent') ? $this->userAgent($request) : null,
            viewportWidth: $this->enabled('viewport') ? $this->viewport($request, 'width') : null,
            viewportHeight: $this->enabled('viewport') ? $this->viewport($request, 'height') : null,
        );
    }

    private function enabled(string $key): bool
    {
        return (bool) $this->config->get("snag.context.{$key}", false);
    }

    private function pageUrl(Request $request): ?string
    {
        $url = $this->string($request->input('page_url'))
            ?? $this->string($request->headers->get('referer'));

        return $url === null ? null : mb_substr($url, 0, self::MAX_URL);
    }

    private function pageTitle(Request $request): ?string
    {
        $title = $this->string($request->input('page_title'));

        return $title === null ? null : mb_substr($title, 0, self::MAX_TITLE);
    }

    /**
     * Taken from the client because the submission endpoint has its own route
     * name; the route the user was actually looking at is only known there.
     */
    private function routeName(Request $request): ?string
    {
        $name = $this->string($request->input('route_name'));

        return $name === null ? null : mb_substr($name, 0, 255);
    }

    private function userAgent(Request $request): ?string
    {
        $agent = $this->string($request->userAgent());

        return $agent === null ? null : mb_substr($agent, 0, self::MAX_USER_AGENT);
    }

    private function viewport(Request $request, string $dimension): ?int
    {
        $value = $request->input("viewport_{$dimension}");

        if (! is_numeric($value)) {
            return null;
        }

        $value = (int) $value;

        return $value > 0 && $value <= 100000 ? $value : null;
    }

    private function string(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $value = trim($value);

        return $value === '' ? null : $value;
    }
}
