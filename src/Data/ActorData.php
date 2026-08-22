<?php

declare(strict_types=1);

namespace Tahsin000\Snag\Data;

/**
 * A portable, host-agnostic snapshot of whoever submitted the feedback.
 *
 * Every field is optional: guest feedback is a first class case, and the
 * package never assumes the host application exposes a name or an email.
 */
final readonly class ActorData
{
    /**
     * @param  array<string, mixed>  $metadata
     */
    public function __construct(
        public ?string $type = null,
        public ?string $id = null,
        public ?string $name = null,
        public ?string $email = null,
        public array $metadata = [],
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
