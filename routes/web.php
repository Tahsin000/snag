<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Tahsin000\Snag\Http\Controllers\ScreenshotLibraryController;
use Tahsin000\Snag\Http\Controllers\StoreFeedbackController;

/*
| The routes are always registered, even while the package is disabled, so that
| route('snag.submit') never breaks in a published view. The
| controllers answer 404 when the package is off.
|
| Prefix and middleware are read at registration time. Re-run
| `php artisan route:cache` after changing either of them.
*/

$prefix = (string) config('snag.route.prefix', '_snag');

Route::middleware((array) config('snag.route.middleware', ['web']))
    ->prefix($prefix)
    ->group(function (): void {
        Route::post('/', StoreFeedbackController::class)
            ->name('snag.submit');
    });

/*
| The crop tool's library is a static file: it needs no session and must not
| share the submission throttle, or a handful of page loads would start
| answering 429.
*/

Route::prefix($prefix)->group(function (): void {
    Route::get('html2canvas.js', ScreenshotLibraryController::class)
        ->name('snag.screenshot-library');
});
