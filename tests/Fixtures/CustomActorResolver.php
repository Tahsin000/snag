<?php

declare(strict_types=1);

namespace Tahsin000\Snag\Tests\Fixtures;

use Illuminate\Http\Request;
use Tahsin000\Snag\Contracts\ActorResolver;
use Tahsin000\Snag\Data\ActorData;

/**
 * Mirrors the "ParticipantActorResolver" example from the README: an
 * application supplying its own actor shape without touching package source.
 */
final class CustomActorResolver implements ActorResolver
{
    public function resolve(Request $request): ?ActorData
    {
        return new ActorData(
            type: 'participant',
            id: 'PX-42',
            name: 'Ada Lovelace',
            email: 'ada@example.test',
            metadata: ['cohort' => 'spring'],
        );
    }
}
