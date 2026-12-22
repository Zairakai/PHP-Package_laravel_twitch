<?php

declare(strict_types=1);

namespace Zairakai\LaravelTwitch\Dto\Bits\Requests;

use Spatie\LaravelData\Attributes\MapOutputName;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;
use Zairakai\LaravelTwitch\Dto\TwitchData;

/**
 * Request DTO for creating a Custom Power-up.
 *
 * @see https://dev.twitch.tv/docs/api/reference/bits#create-custom-power-up
 */
#[MapOutputName(SnakeCaseMapper::class)]
class CreateCustomPowerUpRequest extends TwitchData
{
    public function __construct(
        /**
         * @var string Title, 1 to 45 characters, unique for the broadcaster
         */
        public readonly string $title,

        /**
         * @var int Price in Bits (10-10000)
         */
        public readonly int $bits,

        /**
         * @var string|null Prompt shown to the viewer (max 200 characters)
         */
        public readonly ?string $prompt = null,

        /**
         * @var bool|null Whether the Power-up is enabled (default true at creation)
         */
        public readonly ?bool $isEnabled = null,

        /**
         * @var string|null Background color (hex #RRGGBB)
         */
        public readonly ?string $backgroundColor = null,

        /**
         * @var bool|null Whether the viewer has to write a text
         */
        public readonly ?bool $isUserInputRequired = null,

        /**
         * @var bool|null Whether the redemptions per stream are limited
         */
        public readonly ?bool $isMaxPerStreamEnabled = null,

        /**
         * @var int|null Redemptions per stream (at least 1)
         */
        public readonly ?int $maxPerStream = null,

        /**
         * @var bool|null Whether the redemptions per user and per stream are limited
         */
        public readonly ?bool $isMaxPerUserPerStreamEnabled = null,

        /**
         * @var int|null Redemptions per user and per stream (at least 1)
         */
        public readonly ?int $maxPerUserPerStream = null,

        /**
         * @var bool|null Whether a global cooldown applies
         */
        public readonly ?bool $isGlobalCooldownEnabled = null,

        /**
         * @var int|null Cooldown in seconds (1-604800)
         */
        public readonly ?int $globalCooldownSeconds = null,
    ) {}
}
