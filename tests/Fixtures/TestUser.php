<?php

declare(strict_types=1);

namespace Tahsin000\Snag\Tests\Fixtures;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Foundation\Auth\User as AuthUser;

/**
 * Stands in for whatever the host application authenticates. The package must
 * never know about this class - it is only referenced from tests.
 */
class TestUser extends AuthUser implements Authenticatable
{
    protected $table = 'test_users';

    protected $guarded = [];

    public $timestamps = false;
}
