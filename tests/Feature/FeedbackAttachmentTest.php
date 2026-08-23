<?php

declare(strict_types=1);

namespace Tahsin000\Snag\Tests\Feature;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Tahsin000\Snag\Models\Feedback;
use Tahsin000\Snag\Tests\TestCase;

final class FeedbackAttachmentTest extends TestCase
{
    #[Test]
    public function test_an_image_is_stored_under_a_generated_path(): void
    {
        Storage::fake('local');

        $this->postJson($this->submitUrl(), $this->payload([
            'attachment' => UploadedFile::fake()->image('my secret holiday photo.png', 40, 40),
        ]))->assertCreated();

        $feedback = Feedback::query()->sole();

        $this->assertSame('local', $feedback->attachment_disk);
        $this->assertNotNull($feedback->attachment_path);
        Storage::disk('local')->assertExists($feedback->attachment_path);

        $this->assertStringStartsWith('feedback/'.date('Y/m').'/', $feedback->attachment_path);
        $this->assertStringEndsWith('.png', $feedback->attachment_path);

        // The client supplied filename must never influence the stored path.
        $this->assertStringNotContainsString('holiday', $feedback->attachment_path);
        $this->assertStringNotContainsString(' ', $feedback->attachment_path);
    }

    #[Test]
    public function test_the_storage_disk_and_directory_are_configurable(): void
    {
        Storage::fake('screenshots');

        config([
            'snag.attachments.disk' => 'screenshots',
            'snag.attachments.directory' => 'user-reports',
        ]);

        $this->postJson($this->submitUrl(), $this->payload([
            'attachment' => UploadedFile::fake()->image('shot.jpg'),
        ]))->assertCreated();

        $feedback = Feedback::query()->sole();

        $this->assertSame('screenshots', $feedback->attachment_disk);
        $this->assertStringStartsWith('user-reports/', $feedback->attachment_path);
        Storage::disk('screenshots')->assertExists($feedback->attachment_path);
    }

    #[Test]
    public function test_a_disallowed_file_type_is_rejected(): void
    {
        Storage::fake('local');

        $this->postJson($this->submitUrl(), $this->payload([
            'attachment' => UploadedFile::fake()->create('payload.php', 10, 'application/x-php'),
        ]))->assertStatus(422)->assertJsonValidationErrors('attachment');

        $this->assertSame(0, Feedback::query()->count());
    }

    #[Test]
    public function test_an_svg_is_rejected(): void
    {
        Storage::fake('local');

        $this->postJson($this->submitUrl(), $this->payload([
            'attachment' => UploadedFile::fake()->create('vector.svg', 10, 'image/svg+xml'),
        ]))->assertStatus(422)->assertJsonValidationErrors('attachment');
    }

    #[Test]
    public function test_an_oversized_file_is_rejected(): void
    {
        Storage::fake('local');

        config(['snag.attachments.max_size_kb' => 100]);

        $this->postJson($this->submitUrl(), $this->payload([
            'attachment' => UploadedFile::fake()->image('huge.png')->size(200),
        ]))->assertStatus(422)->assertJsonValidationErrors('attachment');
    }

    #[Test]
    public function test_attachments_are_refused_outright_when_disabled(): void
    {
        Storage::fake('local');

        config(['snag.attachments.enabled' => false]);

        $this->postJson($this->submitUrl(), $this->payload([
            'attachment' => UploadedFile::fake()->image('shot.png'),
        ]))->assertStatus(422)->assertJsonValidationErrors('attachment');

        $this->assertSame(0, Feedback::query()->count());
    }

    #[Test]
    public function test_feedback_without_an_attachment_still_works_when_attachments_are_disabled(): void
    {
        config(['snag.attachments.enabled' => false]);

        $this->postJson($this->submitUrl(), $this->payload())->assertCreated();

        $this->assertNull(Feedback::query()->sole()->attachment_path);
    }

    #[Test]
    public function test_the_attachment_is_optional(): void
    {
        $this->postJson($this->submitUrl(), $this->payload())->assertCreated();

        $feedback = Feedback::query()->sole();

        $this->assertFalse($feedback->hasAttachment());
        $this->assertNull($feedback->attachment_disk);
    }
}
