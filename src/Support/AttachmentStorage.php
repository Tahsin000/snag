<?php

declare(strict_types=1);

namespace Tahsin000\Snag\Support;

use Illuminate\Contracts\Config\Repository as Config;
use Illuminate\Contracts\Filesystem\Factory as FilesystemFactory;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * Stores an uploaded attachment under a generated path.
 *
 * The client supplied filename is never used: it is attacker controlled and
 * would let a submitter influence the stored path or extension.
 */
final class AttachmentStorage
{
    public function __construct(
        private readonly FilesystemFactory $filesystem,
        private readonly Config $config,
    ) {}

    /**
     * @return array{disk: string, path: string}|null
     */
    public function store(?UploadedFile $file): ?array
    {
        if (! $file instanceof UploadedFile || ! $this->enabled()) {
            return null;
        }

        $disk = (string) $this->config->get('snag.attachments.disk', 'local');
        $directory = trim((string) $this->config->get('snag.attachments.directory', 'feedback'), '/');

        $path = sprintf(
            '%s/%s/%s.%s',
            $directory,
            date('Y/m'),
            (string) Str::uuid(),
            $this->extension($file),
        );

        $this->filesystem->disk($disk)->putFileAs(
            dirname($path),
            $file,
            basename($path),
        );

        return ['disk' => $disk, 'path' => $path];
    }

    private function enabled(): bool
    {
        return (bool) $this->config->get('snag.attachments.enabled', false);
    }

    /**
     * Derived from the server side mime guess, falling back to the allowlist
     * rather than to anything the client sent.
     */
    private function extension(UploadedFile $file): string
    {
        $extension = $file->extension();

        if (! is_string($extension) || $extension === '') {
            $extension = 'bin';
        }

        $allowed = (array) $this->config->get('snag.attachments.allowed_mimes', []);
        $allowed = array_map(static fn ($value): string => strtolower((string) $value), $allowed);

        $extension = strtolower($extension);

        return in_array($extension, $allowed, true) ? $extension : 'bin';
    }
}
