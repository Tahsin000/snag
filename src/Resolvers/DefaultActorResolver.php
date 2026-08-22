<?php

declare(strict_types=1);

namespace Tahsin000\Snag\Resolvers;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\Request;
use Tahsin000\Snag\Contracts\ActorResolver;
use Tahsin000\Snag\Data\ActorData;

/**
 * Best-effort actor resolution against whatever the host application happens
 * to authenticate.
 *
 * Everything here is duck typed on purpose: the package must never reference
 * App\Models\User, App\Models\Participant, or any other host class, and must
 * never require a name or an email to exist.
 */
final class DefaultActorResolver implements ActorResolver
{
    public function resolve(Request $request): ?ActorData
    {
        $user = $request->user();

        if ($user === null) {
            return null;
        }

        return new ActorData(
            type: $this->type($user),
            id: $this->identifier($user),
            name: $this->stringAttribute($user, 'name'),
            email: $this->stringAttribute($user, 'email'),
        );
    }

    private function type(mixed $user): string
    {
        return is_object($user) ? $user::class : 'user';
    }

    private function identifier(mixed $user): ?string
    {
        if ($user instanceof Authenticatable) {
            $identifier = $user->getAuthIdentifier();

            return $this->scalarToString($identifier);
        }

        if (is_object($user) && method_exists($user, 'getKey')) {
            return $this->scalarToString($user->getKey());
        }

        if (is_object($user) && isset($user->id)) {
            return $this->scalarToString($user->id);
        }

        return null;
    }

    private function stringAttribute(mixed $user, string $attribute): ?string
    {
        if (! is_object($user)) {
            return null;
        }

        // Covers both plain properties and Eloquent's __get accessors without
        // assuming any particular base class.
        $value = $user->{$attribute} ?? null;

        return $this->scalarToString($value);
    }

    private function scalarToString(mixed $value): ?string
    {
        if ($value === null || is_bool($value) || is_array($value)) {
            return null;
        }

        if (is_object($value) && ! method_exists($value, '__toString')) {
            return null;
        }

        $value = (string) $value;

        return $value === '' ? null : $value;
    }
}
