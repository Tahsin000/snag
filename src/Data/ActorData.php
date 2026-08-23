<?php

declare(strict_types=1);

namespace Tahsin000\Snag\Data;

/**
 * A portable, host-agnostic snapshot of whoever submitted the feedback.
 *
 * Every field is optional: guest feedback is a first class case, and the
 * package never assumes the host application exposes a name or an email.
 */
final class ActorData
{
    /**
     * Properties are marked readonly individually rather than through a
     * `readonly class` declaration, which is PHP 8.2+. The guarantee is the
     * same and the package still installs on PHP 8.1 (Laravel 9/10).
     *
     * @param  array<string, mixed>  $metadata
     */
    public function __construct(
        public readonly ?string $type = null,
        public readonly ?string $id = null,
        public readonly ?string $name = null,
        public readonly ?string $email = null,
        public readonly array $metadata = [],
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'actor_type' => $this->type,
            'actor_id' => $this->id,
            'actor_name' => $this->name,
            'actor_email' => $this->email,
        ];
    }

    public function isEmpty(): bool
    {
        return $this->type === null
            && $this->id === null
            && $this->name === null
            && $this->email === null;
    }
}
