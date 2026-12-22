<?php

declare(strict_types=1);

namespace Zairakai\LaravelTwitch\Services\Concerns;

use Spatie\LaravelData\DataCollection;
use Zairakai\LaravelTwitch\Dto\Bits\BitsLeaderboardEntry;
use Zairakai\LaravelTwitch\Dto\Bits\Cheermote;
use Zairakai\LaravelTwitch\Dto\Bits\CustomPowerUp;
use Zairakai\LaravelTwitch\Dto\Bits\ExtensionTransaction;
use Zairakai\LaravelTwitch\Dto\Bits\Requests\CreateCustomPowerUpRequest;
use Zairakai\LaravelTwitch\Dto\Bits\Requests\UpdateCustomPowerUpRequest;
use Zairakai\LaravelTwitch\Dto\PaginatedResult;

/**
 * Twitch Bits API methods.
 *
 * @see https://dev.twitch.tv/docs/api/reference/bits#get-bits-leaderboard
 */
trait HasBitsMethods
{
    /**
     * Create a Custom Power-up (open beta). A channel holds at most 50, enabled or not.
     *
     * Requires: channel:manage:power_ups
     */
    public function createCustomPowerUp(
        string $broadcasterId,
        CreateCustomPowerUpRequest $createCustomPowerUpRequest,
    ): CustomPowerUp {
        /** @var array<string, mixed> $requestData */
        $requestData = array_filter($createCustomPowerUpRequest->toArray(), static fn (mixed $v): bool => null !== $v);

        $raw = $this->makeQueryAndBodyRequest(
            'POST',
            '/bits/custom_power_ups',
            [
                'broadcaster_id' => $broadcasterId,
            ],
            $requestData,
        );

        /** @var array<int, array<string, mixed>> $items */
        $items = $raw['data'];

        return CustomPowerUp::from($items[0]);
    }

    /**
     * Delete a Custom Power-up (open beta). Only the application that created it can.
     *
     * Requires: channel:manage:power_ups
     */
    public function deleteCustomPowerUp(string $broadcasterId, string $powerUpId): void
    {
        $this->makeRequest('DELETE', '/bits/custom_power_ups', [
            'broadcaster_id' => $broadcasterId,
            'id'             => $powerUpId,
        ]);
    }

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
     * Requires: bits:read or channel:manage:power_ups
     *
     * @param string|array<string>|null $powerUpIds     Filter by specific Power-up id(s), max 50
     * @param bool                      $onlyManageable Only the Power-ups that this application can manage
     *
     * @return DataCollection<int, CustomPowerUp>
     */
    public function getCustomPowerUps(
        string $broadcasterId,
        string|array|null $powerUpIds = null,
        bool $onlyManageable = false,
    ): DataCollection {
        $params = [
            'broadcaster_id' => $broadcasterId,
        ];

        if (null !== $powerUpIds) {
            $params['id'] = $powerUpIds;
        }

        if ($onlyManageable) {
            $params['only_manageable_rewards'] = 'true';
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

    /**
     * Update a Custom Power-up (open beta). Only the application that created it can.
     *
     * Requires: channel:manage:power_ups
     */
    public function updateCustomPowerUp(
        string $broadcasterId,
        string $powerUpId,
        UpdateCustomPowerUpRequest $updateCustomPowerUpRequest,
    ): CustomPowerUp {
        /** @var array<string, mixed> $requestData */
        $requestData = array_filter($updateCustomPowerUpRequest->toArray(), static fn (mixed $v): bool => null !== $v);

        $raw = $this->makeQueryAndBodyRequest(
            'PATCH',
            '/bits/custom_power_ups',
            [
                'broadcaster_id' => $broadcasterId,
                'id'             => $powerUpId,
            ],
            $requestData,
        );

        /** @var array<int, array<string, mixed>> $items */
        $items = $raw['data'];

        return CustomPowerUp::from($items[0]);
    }
}
