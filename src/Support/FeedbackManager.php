<?php

declare(strict_types=1);

namespace Tahsin000\Snag\Support;

use Illuminate\Contracts\Config\Repository as Config;

/**
 * Small read-only helper used by the Blade views, and available to host
 * applications that want the same answers without re-reading config keys.
 */
final class FeedbackManager
{
    /**
     * Position values are mapped to fixed class names so configuration can
     * never inject arbitrary CSS into the page.
     *
     * @var array<string, string>
     */
    private const POSITIONS = [
        'bottom-right' => 'snag-root--br',
        'bottom-left' => 'snag-root--bl',
        'middle-right' => 'snag-root--mr',
        'middle-left' => 'snag-root--ml',
    ];

    private const DEFAULT_POSITION = 'middle-right';

    /**
     * Only a plain hex color is ever accepted here; anything else is
     * discarded so configuration can never inject arbitrary CSS.
     */
    private const HEX_COLOR_PATTERN = '/^#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/';

    /**
     * @var array<int, string>
     */
    private const THEMES = ['auto', 'light', 'dark'];

    public function __construct(private readonly Config $config) {}

    public function enabled(): bool
    {
        return (bool) $this->config->get('snag.enabled', true);
    }

    /**
     * @return array<string, string>
     */
    public function types(): array
    {
        $types = (array) $this->config->get('snag.types', []);

        return array_map(static fn ($label): string => (string) $label, $types);
    }

    public function positionClass(): string
    {
        $position = (string) $this->config->get('snag.widget.position', self::DEFAULT_POSITION);

        return self::POSITIONS[$position] ?? self::POSITIONS[self::DEFAULT_POSITION];
    }

    public function themeClass(): string
    {
        $theme = (string) $this->config->get('snag.widget.theme', 'auto');

        if (! in_array($theme, self::THEMES, true)) {
            $theme = 'auto';
        }

        return 'snag-root--theme-'.$theme;
    }

    /**
     * Inline `style` attribute value for the widget root, overriding the
     * accent color when a valid hex value is configured. Empty when unset
     * or invalid so the stylesheet default applies.
     */
    public function colorStyle(): string
    {
        $color = (string) $this->config->get('snag.widget.color', '');

        if ($color === '' || ! preg_match(self::HEX_COLOR_PATTERN, $color)) {
            return '';
        }

        $foreground = $this->readableForegroundFor($color);

        return "--snag-color-accent:{$color};--snag-color-accent-fg:{$foreground};";
    }

    private function readableForegroundFor(string $hex): string
    {
        $hex = ltrim($hex, '#');

        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }

        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));

        // Relative luminance (WCAG), cheap approximation without gamma correction.
        $luminance = (0.299 * $r + 0.587 * $g + 0.114 * $b) / 255;

        return $luminance > 0.6 ? '#1a1d21' : '#ffffff';
    }

    public function label(string $key, string $default = ''): string
    {
        return (string) $this->config->get("snag.widget.{$key}", $default);
    }

    /**
     * The crop tool renders the page into a canvas in the browser; it never
     * asks for screen-sharing permission. It can only attach its result when
     * attachments are enabled at all.
     */
    public function screenshotEnabled(): bool
    {
        return (bool) $this->config->get('snag.widget.screenshot', false)
            && $this->attachmentsEnabled();
    }

    /**
     * Where the browser loads html2canvas from. Defaults to the package route
     * so the widget works without publishing anything.
     */
    public function screenshotLibraryUrl(): string
    {
        $configured = $this->config->get('snag.widget.screenshot_library_url');

        if (is_string($configured) && $configured !== '') {
            return $configured;
        }

        return route('snag.screenshot-library');
    }

    public function maxAttachmentBytes(): int
    {
        return $this->maxAttachmentKb() * 1024;
    }

    public function attachmentsEnabled(): bool
    {
        return (bool) $this->config->get('snag.attachments.enabled', false);
    }

    /**
     * The `accept` attribute is a convenience for the file picker only; the
     * real check happens server side.
     */
    public function attachmentAccept(): string
    {
        $mimes = (array) $this->config->get('snag.attachments.allowed_mimes', []);

        $extensions = array_map(
            static fn ($mime): string => '.'.ltrim(strtolower((string) $mime), '.'),
            $mimes,
        );

        return implode(',', $extensions);
    }

    public function maxAttachmentKb(): int
    {
        return (int) $this->config->get('snag.attachments.max_size_kb', 5120);
    }

    public function messageMax(): int
    {
        return (int) $this->config->get('snag.validation.message_max', 5000);
    }

    public function collectsViewport(): bool
    {
        return (bool) $this->config->get('snag.context.viewport', false);
    }

    public function collectsPageUrl(): bool
    {
        return (bool) $this->config->get('snag.context.page_url', false);
    }

    public function collectsPageTitle(): bool
    {
        return (bool) $this->config->get('snag.context.page_title', false);
    }

    public function collectsRouteName(): bool
    {
        return (bool) $this->config->get('snag.context.route_name', false);
    }
}
