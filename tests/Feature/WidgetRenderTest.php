<?php

declare(strict_types=1);

namespace Tahsin000\Snag\Tests\Feature;

use Illuminate\Support\Facades\Blade;
use PHPUnit\Framework\Attributes\Test;
use Tahsin000\Snag\Tests\TestCase;

final class WidgetRenderTest extends TestCase
{
    #[Test]
    public function test_it_renders_the_launcher_the_modal_and_the_form(): void
    {
        $html = $this->render();

        $this->assertStringContainsString('data-snag-root', $html);
        $this->assertStringContainsString('data-snag-launcher', $html);
        $this->assertStringContainsString('data-snag-modal', $html);
        $this->assertStringContainsString('data-snag-form', $html);
        $this->assertStringContainsString('id="snag-styles"', $html);
        $this->assertStringContainsString('id="snag-scripts"', $html);
        $this->assertStringContainsString('action="'.route('snag.submit').'"', $html);
    }

    #[Test]
    public function test_it_includes_a_csrf_field(): void
    {
        $this->assertStringContainsString('name="_token"', $this->render());
    }

    #[Test]
    public function test_it_renders_every_configured_type_label(): void
    {
        $html = $this->render();

        foreach (config('snag.types') as $key => $label) {
            $this->assertStringContainsString('value="'.$key.'"', $html);
            $this->assertStringContainsString($label, $html);
        }
    }

    #[Test]
    public function test_it_carries_the_accessibility_hooks(): void
    {
        $html = $this->render();

        $this->assertStringContainsString('aria-haspopup="dialog"', $html);
        $this->assertStringContainsString('aria-expanded="false"', $html);
        $this->assertStringContainsString('aria-controls="snag-modal"', $html);
        $this->assertStringContainsString('role="dialog"', $html);
        $this->assertStringContainsString('aria-modal="true"', $html);
        $this->assertStringContainsString('aria-labelledby="snag-modal-title"', $html);
        $this->assertStringContainsString('<label class="snag-field__label" for="snag-message">', $html);
        $this->assertStringContainsString('<legend class="snag-legend">', $html);
    }

    #[Test]
    public function test_the_default_position_is_middle_right(): void
    {
        $this->assertStringContainsString('snag-root--mr', $this->rootClasses());
    }

    #[Test]
    public function test_the_position_can_be_moved_to_the_other_edges(): void
    {
        foreach ([
            'middle-left' => 'snag-root--ml',
            'bottom-right' => 'snag-root--br',
            'bottom-left' => 'snag-root--bl',
        ] as $position => $expected) {
            config(['snag.widget.position' => $position]);

            $classes = $this->rootClasses();

            $this->assertStringContainsString($expected, $classes);
            $this->assertStringNotContainsString('snag-root--mr', $classes);
        }
    }

    #[Test]
    public function test_an_unknown_position_falls_back_to_middle_right(): void
    {
        config(['snag.widget.position' => 'top-left; } body { display:none']);

        $html = $this->render();

        $this->assertStringContainsString('snag-root--mr', $this->rootClasses($html));
        $this->assertStringNotContainsString('body { display:none', $html);
    }

    #[Test]
    public function test_a_valid_accent_color_becomes_an_inline_custom_property(): void
    {
        config(['snag.widget.color' => '#e11d48']);

        $this->assertStringContainsString('--snag-color-accent:#e11d48;', $this->render());
    }

    #[Test]
    public function test_an_invalid_accent_color_is_discarded(): void
    {
        config(['snag.widget.color' => 'red; } body { display:none']);

        $html = $this->render();

        $this->assertStringNotContainsString('--snag-color-accent:red', $html);
        $this->assertStringNotContainsString('body { display:none', $html);
    }

    #[Test]
    public function test_the_crop_tool_renders_when_screenshots_are_enabled(): void
    {
        $html = $this->render();

        $this->assertStringContainsString('class="snag-crop"', $html);
        $this->assertStringContainsString('class="snag-capture__start"', $html);
    }

    /**
     * Asserted against the rendered markup rather than `data-snag-crop`, which
     * also appears inside the script block's selectors.
     */
    #[Test]
    public function test_the_crop_tool_disappears_when_screenshots_are_disabled(): void
    {
        config(['snag.widget.screenshot' => false]);

        $html = $this->render();

        $this->assertStringNotContainsString('class="snag-crop"', $html);
        $this->assertStringNotContainsString('class="snag-capture__start"', $html);
    }

    #[Test]
    public function test_the_crop_tool_disappears_when_attachments_are_disabled(): void
    {
        config([
            'snag.widget.screenshot' => true,
            'snag.attachments.enabled' => false,
        ]);

        $this->assertStringNotContainsString('class="snag-crop"', $this->render());
    }

    /**
     * The crop tool renders the DOM to a canvas on purpose: asking for a
     * screen-sharing permission just to file feedback is the friction this
     * package exists to avoid.
     */
    #[Test]
    public function test_it_never_reaches_for_a_screen_sharing_api(): void
    {
        $html = $this->render();

        $this->assertStringNotContainsString('getDisplayMedia', $html);
        $this->assertStringNotContainsString('getUserMedia', $html);
    }

    private function rootClasses(?string $html = null): string
    {
        $html ??= $this->render();

        preg_match('/class="(snag-root[^"]*)"/', $html, $matches);

        return $matches[1] ?? '';
    }

    #[Test]
    public function test_an_unknown_theme_falls_back_to_auto(): void
    {
        config(['snag.widget.theme' => 'neon']);

        $this->assertStringContainsString('snag-root--theme-auto', $this->render());
    }

    #[Test]
    public function test_configured_labels_are_escaped(): void
    {
        config([
            'snag.widget.title' => '<script>alert(1)</script>',
            'snag.types' => ['bug' => '<img src=x onerror=alert(1)>'],
        ]);

        $html = $this->render();

        $this->assertStringNotContainsString('<script>alert(1)</script>', $html);
        $this->assertStringNotContainsString('<img src=x', $html);
        $this->assertStringContainsString('&lt;script&gt;', $html);
    }

    #[Test]
    public function test_javascript_messages_are_json_encoded_safely(): void
    {
        config(['snag.widget.success_message' => '</script><script>alert(1)</script>']);

        $html = $this->render();

        $this->assertStringNotContainsString('</script><script>alert(1)', $html);
    }

    #[Test]
    public function test_the_attachment_field_disappears_when_attachments_are_disabled(): void
    {
        config(['snag.attachments.enabled' => false]);

        $this->assertStringNotContainsString('name="attachment"', $this->render());
    }

    #[Test]
    public function test_including_the_widget_twice_on_one_page_emits_the_assets_once(): void
    {
        // Blade::render() rather than Testbench's blade() helper, which the
        // Laravel 9 lane's lowest testbench (7.0.0) does not ship.
        $html = (string) Blade::render(
            "@include('snag::widget')\n@include('snag::widget')"
        );

        $this->assertSame(2, substr_count($html, 'class="snag-launcher"'));
        $this->assertSame(1, substr_count($html, 'id="snag-styles"'));
        $this->assertSame(1, substr_count($html, 'id="snag-scripts"'));
    }

    private function render(): string
    {
        return (string) view('snag::widget')->render();
    }
}
