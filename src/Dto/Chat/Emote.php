<?php

declare(strict_types=1);

namespace Zairakai\LaravelTwitch\Dto\Chat;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;
use Zairakai\LaravelTwitch\Dto\TwitchData;

/**
 * Represents a Twitch emote (channel, global, or emote set).
 *
 * @see https://dev.twitch.tv/docs/api/reference/chat#get-channel-emotes
 */
#[MapInputName(SnakeCaseMapper::class)]
class Emote extends TwitchData
{
    public function __construct(
        /**
         * @var string Emote ID
         */
        public string $id,

        /**
         * @var string Emote name/code
         */
        public string $name,

        /**
         * @var array{url_1x?: string, url_2x?: string, url_4x?: string} Image URLs (empty for Get User Emotes: use the template)
         */
        public array $images = [],

        /**
         * @var array<string> Formats: animated, static
         */
        public array $format = [],

        /**
         * @var array<string> Scales: 1.0, 2.0, 3.0
         */
        public array $scale = [],

        /**
         * @var array<string> Theme modes: dark, light
         */
        public array $themeMode = [],

        /**
         * @var string|null Emote type: bitstier, follower, subscriptions
         */
        public ?string $emoteType = null,

        /**
         * @var string|null Emote set ID
         */
        public ?string $emoteSetId = null,

        /**
         * @var string|null Tier (for sub emotes): 1000, 2000, 3000
         */
        public ?string $tier = null,

        /**
         * @var string|null Owner channel ID (Get Emote Sets and Get User Emotes)
         */
        public ?string $ownerId = null,
    ) {}
}
