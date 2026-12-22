<?php

declare(strict_types=1);

namespace Zairakai\LaravelTwitch\Dto\EventSub\Events;

/**
 * The reference of the charity campaign events names the broadcaster `broadcaster_user_*` (changelog of 2026-11-24),
 * where it showed `broadcaster_*` before: both are read, whichever Twitch sends.
 */
trait ReadsCharityBroadcaster
{
    /**
     * @param array<mixed> $properties
     *
     * @return array<mixed>
     */
    public static function prepareForPipeline(array $properties): array
    {
        $properties = parent::prepareForPipeline($properties);

        foreach (['id', 'name', 'login'] as $field) {
            if (isset($properties['broadcaster_user_' . $field])) {
                $properties['broadcaster_' . $field] ??= $properties['broadcaster_user_' . $field];
            }
        }

        return $properties;
    }
}
