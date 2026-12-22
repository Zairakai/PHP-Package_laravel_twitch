<?php

declare(strict_types=1);

namespace Zairakai\LaravelTwitch\Dto\EventSub\Events;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;
use Zairakai\LaravelTwitch\Dto\TwitchData;

/**
 * Payload of a `channel.subscription.end` EventSub notification.
 *
 * @see https://dev.twitch.tv/docs/eventsub/reference/channel#channel-subscription-end
 */
#[MapInputName(SnakeCaseMapper::class)]
class ChannelSubscriptionEndEvent extends TwitchData implements EventSubEvent
{
    public function __construct(
        public string $userId,
        public string $userLogin,
        public string $userName,
        public string $broadcasterUserId,
        public string $broadcasterUserLogin,
        public string $broadcasterUserName,

        /**
         * @var string Subscription tier: 1000, 2000 or 3000
         */
        public string $tier,
        public bool $isGift,

        /**
         * @var bool Whether the subscription that ended was a free trial
         */
        public bool $isFreeTrial = false,
    ) {}

    public function getBroadcasterUserId(): string
    {
        return $this->broadcasterUserId;
    }
}
