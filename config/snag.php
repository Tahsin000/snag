<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Global Switch
    |--------------------------------------------------------------------------
    |
    | When disabled the widget renders nothing and the submission endpoint
    | responds with 404. Nothing else in the package changes behaviour.
    |
    */

    'enabled' => env('SNAG_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Database Table
    |--------------------------------------------------------------------------
    |
    | Rename this if "feedback" collides with an existing table in your
    | application. Publish the migration and rename it there as well.
    |
    */

    'table' => env('SNAG_TABLE', 'feedback'),

    /*
    |--------------------------------------------------------------------------
    | Route
    |--------------------------------------------------------------------------
    |
    | Middleware and prefix used by the submission endpoint. Run
    | `php artisan route:cache` again after changing anything here.
    |
    */

    'route' => [
        'prefix' => '_snag',

        'middleware' => [
            'web',
            'throttle:10,1',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Actor Resolver
    |--------------------------------------------------------------------------
    |
    | Class implementing Tahsin000\Snag\Contracts\ActorResolver.
    | Swap it to capture your own user/participant/customer shape. Must be a
    | class-string: closures cannot survive `config:cache`.
    |
    */

    'actor_resolver' => \Tahsin000\Snag\Resolvers\DefaultActorResolver::class,

    /*
    |--------------------------------------------------------------------------
    | Suggestion Provider
    |--------------------------------------------------------------------------
    |
    | Extension point reserved for future "instant help" behaviour. The default
    | implementation returns no suggestions and performs no work.
    |
    */

    'suggestion_provider' => \Tahsin000\Snag\Suggestions\NullSuggestionProvider::class,

    /*
    |--------------------------------------------------------------------------
    | Feedback Types
    |--------------------------------------------------------------------------
    |
    | Key is persisted, value is the human readable label. Add your own keys
    | freely: the column is a VARCHAR, not an enum, so no migration is needed.
    |
    */

    'types' => [
        'bug' => 'Something is broken',
        'suggestion' => 'I have a suggestion',
        'help' => 'I need help',
        'general' => 'General feedback',
    ],

    /*
    |--------------------------------------------------------------------------
    | Validation
    |--------------------------------------------------------------------------
    */

    'validation' => [
        'message_min' => 3,
        'message_max' => 5000,
    ],

    /*
    |--------------------------------------------------------------------------
    | Widget
    |--------------------------------------------------------------------------
    |
    | position: middle-right | middle-left | bottom-right | bottom-left
    |           (anything else falls back to middle-right; arbitrary CSS is
    |           never accepted here)
    | theme:    auto | light | dark
    | color:    optional accent hex color (e.g. "#1d4ed8"). Anything that
    |           isn't a valid #rgb/#rrggbb hex value is ignored and the
    |           stylesheet default is used instead.
    | screenshot: enables the crop tool inside the panel. The user drags a
    |           region, the browser renders that region to a canvas and the
    |           result is attached. No screen-sharing permission is ever
    |           requested, and the whole step is optional.
    | screenshot_library_url: where to load the vendored html2canvas build
    |           from. Null serves it through the package route, which needs
    |           no publishing. Point it at your own asset if you would rather
    |           serve the file statically.
    |
    */

    'widget' => [
        'position' => 'middle-right',
        'theme' => 'auto',
        'color' => env('SNAG_COLOR'),
        'screenshot' => true,
        'screenshot_library_url' => null,
        'button_text' => 'Feedback',
        'title' => 'How can we help?',
        'type_legend' => 'What kind of feedback is this?',
        'message_label' => 'Tell us more',
        'placeholder' => 'Tell us what happened...',
        'attachment_label' => 'Screenshot or image (optional)',
        'screenshot_button_text' => 'Select an area of the page',
        'screenshot_hint' => 'Drag to select the area you want to report',
        'screenshot_busy_text' => 'Capturing...',
        'screenshot_retake_text' => 'Select again',
        'screenshot_remove_text' => 'Remove',
        'submit_text' => 'Send feedback',
        'close_text' => 'Close',
        'success_message' => 'Thank you for your feedback.',
        'error_message' => 'Something went wrong. Please try again.',
        'expired_message' => 'Your session expired. Please reload the page and try again.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Context Collection
    |--------------------------------------------------------------------------
    |
    | Strict allowlist. Only the keys below are ever persisted; the package
    | never stores cookies, tokens, session contents or the request payload.
    |
    */

    'context' => [
        'page_url' => true,
        'page_title' => true,
        'route_name' => true,
        'user_agent' => true,
        'viewport' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Attachments
    |--------------------------------------------------------------------------
    */

    'attachments' => [
        'enabled' => true,
        'disk' => env('SNAG_DISK', 'local'),
        'directory' => 'feedback',
        'max_size_kb' => 5120,
        'allowed_mimes' => [
            'jpg',
            'jpeg',
            'png',
            'webp',
        ],
    ],

];
