<?php

declare(strict_types=1);

namespace Zairakai\LaravelTwitch\Services\Concerns;

use Spatie\LaravelData\DataCollection;
use Zairakai\LaravelTwitch\Dto\Bits\BitsLeaderboardEntry;
use Zairakai\LaravelTwitch\Dto\Bits\Cheermote;
use Zairakai\LaravelTwitch\Dto\Bits\CustomPowerUp;
use Zairakai\LaravelTwitch\Dto\Bits\ExtensionTransaction;
use Zairakai\LaravelTwitch\Dto\PaginatedResult;

/**
 * Twitch Bits API methods.
 *
 * @see https://dev.twitch.tv/docs/api/reference/bits#get-bits-leaderboard
 */
trait HasBitsMethods
{
    /**
     * Get the top bits leaderboard for a broadcaster's channel.
     *
     * Requires: bits:read
     *
     * @param int    $count  Number of results to return (1-100)
     * @param string $period day, week, month, year, or all (Twitch only accepts lowercase: any case is lowercased)
     *
     * @return DataCollection<int, BitsLeaderboardEntry>
     */
    public function getBitsLeaderboard(
        int $count = 10,
        string $period = 'all',
        ?string $userId = null,
        ?string $startedAt = null,
    ): DataCollection {
        $params = [
            'count'  => $count,
            'period' => strtolower($period),
        ];

        if (null !== $userId) {
            $params['user_id'] = $userId;
        }

        if (null !== $startedAt) {
            $params['started_at'] = $startedAt;
        }

        $raw = $this->makeRequest(
            'GET',
            '/bits/leaderboard',
            $params,
        );

        /** @var list<array<string, mixed>> $items */
        $items = $raw['data'] ?? [];

        /** @var DataCollection<int, BitsLeaderboardEntry> $dataCollection */
        $dataCollection = BitsLeaderboardEntry::collect($items, DataCollection::class);

        return $dataCollection;
    }

    /**
     * Get the list of Cheermotes for a broadcaster's channel.
     *
     * Requires: no scope
     *
     * @return DataCollection<int, Cheermote>
     */
    public function getCheermotes(?string $broadcasterId = null): DataCollection
    {
        $params = [];

        if (null !== $broadcasterId) {
            $params['broadcaster_id'] = $broadcasterId;
        }

        $raw = $this->makeCachedRequest(
            'cheermotes',
            '/bits/cheermotes',
            $params,
        );

        /** @var list<array<string, mixed>> $items */
        $items = $raw['data'] ?? [];

        /** @var DataCollection<int, Cheermote> $dataCollection */
        $dataCollection = Cheermote::collect($items, DataCollection::class);

        return $dataCollection;
    }

    /**
     * Get a broadcaster's custom Bits Power-ups (the catalog entries -
     * distinct from a specific redemption of one, see
     * ChannelCustomPowerUpRedemptionAddEvent).
     *
     * Requires: bits:read
     *
     * @param string|array<string>|null $powerUpIds Filter by specific Power-up id(s), max 50
     *
     * @return DataCollection<int, CustomPowerUp>
     */
    public function getCustomPowerUps(string $broadcasterId, string|array|null $powerUpIds = null): DataCollection
    {
        $params = [
            'broadcaster_id' => $broadcasterId,
        ];

        if (null !== $powerUpIds) {
            $params['id'] = $powerUpIds;
        }

        $raw = $this->makeRequest(
            'GET',
            '/bits/custom_power_ups',
            $params,
        );

        /** @var list<array<string, mixed>> $items */
        $items = $raw['data'] ?? [];

        /** @var DataCollection<int, CustomPowerUp> $dataCollection */
        $dataCollection = CustomPowerUp::collect($items, DataCollection::class);

        return $dataCollection;
    }

    /**
     * Get a list of transactions for an extension.
     *
     * Requires: app access token
     *
     * @param string|array<string>|null $transactionIds Filter by specific transaction ID(s)
     *
     * @return PaginatedResult<ExtensionTransaction>
     */
    public function getExtensionTransactions(
        string $extensionId,
        string|array|null $transactionIds = null,
        ?string $after = null,
        int $first = 20,
    ): PaginatedResult {
        $params = [
            'extension_id' => $extensionId,
            'first'        => $first,
        ];

        if (null !== $transactionIds) {
            $params['id'] = $transactionIds;
        }

        if (null !== $after) {
            $params['after'] = $after;
        }

        $raw = $this->makeRequest(
            'GET',
            '/extensions/transactions',
            $params,
        );

        return PaginatedResult::fromRaw($raw, ExtensionTransaction::class);
    }
}
