<?php

declare(strict_types=1);

namespace Tahsin000\Snag\Http\Controllers;

use Illuminate\Contracts\Config\Repository as Config;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Serves the vendored html2canvas build used by the crop tool.
 *
 * Shipping it through a route keeps the integration to a single Blade include:
 * no `vendor:publish`, no npm, no build step. Applications that prefer a static
 * asset can publish the file and point `widget.screenshot_library_url` at it.
 */
final class ScreenshotLibraryController
{
    private const LIBRARY = __DIR__.'/../../../resources/js/html2canvas.min.js';

    public function __construct(private readonly Config $config) {}

    public function __invoke(): Response
    {
        if (! $this->config->get('snag.enabled', true)) {
            return new Response('', 404);
        }

        $response = new BinaryFileResponse(self::LIBRARY, 200, [
            'Content-Type' => 'application/javascript; charset=utf-8',
            'X-Content-Type-Options' => 'nosniff',
        ]);

        // The file only ever changes with a package release, so it is safe to
        // cache hard. Revalidation still works through the ETag.
        $response->setAutoEtag();
        $response->setAutoLastModified();
        $response->setPublic();
        $response->setMaxAge(31536000);

        return $response;
    }
}
