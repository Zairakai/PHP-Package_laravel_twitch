<?php

declare(strict_types=1);

namespace Zairakai\LaravelTwitch\Dto\Analytics;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;
use Zairakai\LaravelTwitch\Dto\TwitchData;

/**
 * Represents an analytics report URL for an extension.
 *
 * @see https://dev.twitch.tv/docs/api/reference/analytics#get-extension-analytics
 */
#[MapInputName(SnakeCaseMapper::class)]
class ExtensionAnalytics extends TwitchData
{
    public function __construct(
        /**
         * @var string Extension client ID
         */
        public string $extensionId,

        /**
         * @var string URL to download the analytics report (CSV)
         */
        #[MapInputName('URL')]
        public string $url,

        /**
         * @var string Report type (e.g. overview_v2)
         */
        public string $type,

        /**
         * @var array<string, string> Report date range (started_at, ended_at as RFC3339 strings)
         */
        public array $dateRange = [],
    ) {}
}
