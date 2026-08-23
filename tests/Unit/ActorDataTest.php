<?php

declare(strict_types=1);

namespace Tahsin000\Snag\Tests\Unit;

use Error;
use PHPUnit\Framework\Attributes\Test;
use Tahsin000\Snag\Data\ActorData;
use Tahsin000\Snag\Tests\TestCase;

final class ActorDataTest extends TestCase
{
    #[Test]
    public function test_every_field_defaults_to_null(): void
    {
        $actor = new ActorData;

        $this->assertNull($actor->type);
        $this->assertNull($actor->id);
        $this->assertNull($actor->name);
        $this->assertNull($actor->email);
        $this->assertSame([], $actor->metadata);
        $this->assertTrue($actor->isEmpty());
    }

    #[Test]
    public function test_it_maps_to_the_actor_columns(): void
    {
        $actor = new ActorData(type: 'participant', id: '7', name: 'Ada', email: 'ada@example.test');

        $this->assertSame([
            'actor_type' => 'participant',
            'actor_id' => '7',
            'actor_name' => 'Ada',
            'actor_email' => 'ada@example.test',
        ], $actor->toArray());

        $this->assertFalse($actor->isEmpty());
    }

    #[Test]
    public function test_it_is_readonly(): void
    {
        $actor = new ActorData(type: 'user');

        $this->expectException(Error::class);

        // @phpstan-ignore-next-line intentionally mutating a readonly property
        $actor->type = 'other';
    }
}
