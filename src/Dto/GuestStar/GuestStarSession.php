<?php

declare(strict_types=1);

namespace Zairakai\LaravelTwitch\Dto\GuestStar;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;
use Zairakai\LaravelTwitch\Dto\TwitchData;

/**
 * Represents a Guest Star session.
 *
 * @see https://dev.twitch.tv/docs/api/reference/guest-star#get-guest-star-session
 */
#[MapInputName(SnakeCaseMapper::class)]
class GuestStarSession extends TwitchData
{
    public function __construct(
        /**
         * @var string Session ID
         */
        public string $id,

        /**
         * @var list<array<string, mixed>> Guests in the session with slot assignments
         */
        public array $guests = [],
    ) {}
}
