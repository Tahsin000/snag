<?php

declare(strict_types=1);

namespace Tahsin000\Snag\Tests\Unit;

use Illuminate\Http\Request;
use PHPUnit\Framework\Attributes\Test;
use Tahsin000\Snag\Resolvers\DefaultActorResolver;
use Tahsin000\Snag\Tests\TestCase;

final class DefaultActorResolverTest extends TestCase
{
    #[Test]
    public function test_it_returns_null_for_a_guest(): void
    {
        $this->assertNull((new DefaultActorResolver)->resolve(Request::create('/')));
    }

    #[Test]
    public function test_it_reads_identifier_name_and_email_when_available(): void
    {
        $user = new class
        {
            public $id = 42;

            public $name = 'Ada Lovelace';

            public $email = 'ada@example.test';

            public function getKey()
            {
                return $this->id;
            }
        };

        $actor = (new DefaultActorResolver)->resolve($this->requestFor($user));

        $this->assertNotNull($actor);
        $this->assertSame($user::class, $actor->type);
        $this->assertSame('42', $actor->id);
        $this->assertSame('Ada Lovelace', $actor->name);
        $this->assertSame('ada@example.test', $actor->email);
    }

    #[Test]
    public function test_it_tolerates_a_user_without_a_name_or_email(): void
    {
        $user = new class
        {
            public $id = 'a7f3-uuid';

            public function getKey()
            {
                return $this->id;
            }
        };

        $actor = (new DefaultActorResolver)->resolve($this->requestFor($user));

        $this->assertNotNull($actor);
        $this->assertSame('a7f3-uuid', $actor->id);
        $this->assertNull($actor->name);
        $this->assertNull($actor->email);
    }

    #[Test]
    public function test_it_tolerates_a_user_without_any_identifier(): void
    {
        $user = new class {};

        $actor = (new DefaultActorResolver)->resolve($this->requestFor($user));

        $this->assertNotNull($actor);
        $this->assertNull($actor->id);
        $this->assertSame($user::class, $actor->type);
    }

    private function requestFor(object $user): Request
    {
        $request = Request::create('/');
        $request->setUserResolver(static fn () => $user);

        return $request;
    }
}
