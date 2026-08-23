<?php

declare(strict_types=1);

namespace Tahsin000\Snag\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $type
 * @property string $status
 * @property string $message
 * @property string|null $actor_type
 * @property string|null $actor_id
 * @property string|null $actor_name
 * @property string|null $actor_email
 * @property string|null $page_url
 * @property string|null $page_title
 * @property string|null $route_name
 * @property string|null $user_agent
 * @property string|null $attachment_disk
 * @property string|null $attachment_path
 * @property array|null $context
 * @property array|null $metadata
 */
class Feedback extends Model
{
    public const STATUS_NEW = 'new';

    /**
     * The package owns every column, and input reaches this model only after
     * validation and DTO mapping, so mass assignment protection adds nothing.
     */
    protected $guarded = [];

    public function getTable(): string
    {
        return $this->table
            ?? (string) config('snag.table', 'feedback');
    }

    /**
     * Declared as a property rather than through the `casts()` method, which
     * only exists from Laravel 11. The property is honoured identically on
     * Laravel 9 through 13.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'context' => 'array',
        'metadata' => 'array',
    ];

    public function hasAttachment(): bool
    {
        return $this->attachment_path !== null;
    }

    public function isFromGuest(): bool
    {
        return $this->actor_id === null;
    }
}
