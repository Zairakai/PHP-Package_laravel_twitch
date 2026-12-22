<?php

declare(strict_types=1);

namespace Zairakai\LaravelTwitch\Dto\Charity;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;
use Zairakai\LaravelTwitch\Dto\TwitchData;

/**
 * Represents a donation to a charity campaign.
 *
 * @see https://dev.twitch.tv/docs/api/reference/charity#get-charity-campaign-donations
 */
#[MapInputName(SnakeCaseMapper::class)]
class CharityDonation extends TwitchData
{
    public function __construct(
        /**
         * @var string Donation ID
         */
        public string $id,

        /**
         * @var string ID of the charity campaign
         */
        public string $campaignId,

        /**
         * @var string User ID of the donor
         */
        public string $userId,

        /**
         * @var string User login of the donor
         */
        public string $userLogin,

        /**
         * @var string Display name of the donor
         */
        public string $userName,

        /**
         * @var array{value: int, decimal_places: int, currency: string} Donation amount
         */
        public array $amount,
    ) {}
}
