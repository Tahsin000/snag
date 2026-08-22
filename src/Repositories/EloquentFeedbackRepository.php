<?php

declare(strict_types=1);

namespace Tahsin000\Snag\Repositories;

use Tahsin000\Snag\Contracts\FeedbackRepository;
use Tahsin000\Snag\Data\ActorData;
use Tahsin000\Snag\Data\FeedbackData;
use Tahsin000\Snag\Models\Feedback;

final class EloquentFeedbackRepository implements FeedbackRepository
{
    /**
     * Columns that are VARCHAR(255) in the schema and therefore truncated
     * rather than allowed to blow up the insert.
     *
     * @var array<int, string>
     */
    private const TRUNCATED = [
        'page_title',
        'route_name',
        'actor_type',
        'actor_id',
        'actor_name',
        'actor_email',
        'attachment_disk',
        'attachment_path',
    ];

    /**
     * @param  array{disk: string, path: string}|null  $attachment
     */
    public function create(
        FeedbackData $data,
        ?ActorData $actor = null,
        ?array $attachment = null,
    ): Feedback {
        $attributes = $data->toArray();

        if ($actor instanceof ActorData) {
            $attributes = array_merge($attributes, $actor->toArray());

            if ($actor->metadata !== []) {
                $attributes['metadata'] = array_merge(
                    $attributes['metadata'] ?? [],
                    ['actor' => $actor->metadata],
                );
            }
        }

        if ($attachment !== null) {
            $attributes['attachment_disk'] = $attachment['disk'];
            $attributes['attachment_path'] = $attachment['path'];
        }

        return Feedback::query()->create($this->truncate($attributes));
    }

    /**
     * @param  array<string, mixed>  $attributes
     * @return array<string, mixed>
     */
    private function truncate(array $attributes): array
    {
        foreach (self::TRUNCATED as $column) {
            if (is_string($attributes[$column] ?? null)) {
                $attributes[$column] = mb_substr($attributes[$column], 0, 255);
            }
        }

        return $attributes;
    }
}
