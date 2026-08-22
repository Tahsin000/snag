<?php

declare(strict_types=1);

namespace Tahsin000\Snag\Contracts;

use Illuminate\Http\Request;
use Tahsin000\Snag\Data\ActorData;

/**
 * The portability boundary between the package and the host application's
 * identity model.
 *
 * Implement this in your application to describe your own user, participant,
 * customer or tenant. Return null for anonymous submissions.
 */
interface ActorResolver
{
    public function resolve(Request $request): ?ActorData;
}
