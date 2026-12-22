<?php

declare(strict_types=1);

namespace Zairakai\LaravelTwitch\Dto\Streams;

use Carbon\Carbon;
use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;
use Zairakai\LaravelTwitch\Dto\EventSub\Casts\FlexibleDateTimeCast;
use Zairakai\LaravelTwitch\Dto\TwitchData;

/**
 * Represents a stream marker (created manually on a live stream).
 *
 * Used both as a standalone result from createStreamMarker and as a nested
 * item inside StreamMarkerVideo (returned by getStreamMarkers).
 *
 * @see https://dev.twitch.tv/docs/api/reference/streams#create-stream-marker
 * @see https://dev.twitch.tv/docs/api/reference/streams#get-stream-markers
 */
#[MapInputName(SnakeCaseMapper::class)]
class StreamMarker extends TwitchData
{
    public function __construct(
        /**
         * @var string Marker ID
         */
        public string $id,

        /**
         * @var string|null Marker description
         */
        public ?string $description = null,

        /**
         * @var int|null Position in the stream in seconds
         */
        public ?int $positionSeconds = null,

        /**
         * @var bool|null Whether this marker was auto-highlighted by the editor
         */
        public ?bool $isEditorHighlight = null,

        /**
         * @var string|null URL to the marker in the VOD
         */
        #[MapInputName('URL')]
        public ?string $url = null,

        /**
         * @var string|null Broadcaster ID (only present in createStreamMarker response)
         */
        public ?string $broadcasterId = null,

        /**
         * @var Carbon|null When the marker was created
         */
        #[WithCast(FlexibleDateTimeCast::class)]
        public ?Carbon $createdAt = null,
    ) {}
}
