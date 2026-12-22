<?php

declare(strict_types=1);

namespace Zairakai\LaravelTwitch\Tests\Unit\Services;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use ReflectionMethod;
use RuntimeException;
use Zairakai\LaravelTwitch\Dto\Channel\Requests\CreateScheduleSegmentRequest;
use Zairakai\LaravelTwitch\Dto\Channel\Requests\UpdateChannelRequest;
use Zairakai\LaravelTwitch\Dto\Channel\Requests\UpdateScheduleSegmentRequest;
use Zairakai\LaravelTwitch\Dto\Channel\Requests\UpdateScheduleSettingsRequest;
use Zairakai\LaravelTwitch\Dto\ChannelPoints\Requests\CreateCustomRewardRequest;
use Zairakai\LaravelTwitch\Dto\ChannelPoints\Requests\UpdateCustomRewardRequest;
use Zairakai\LaravelTwitch\Dto\Chat\Requests\UpdateChatSettingsRequest;
use Zairakai\LaravelTwitch\Dto\GuestStar\Requests\UpdateGuestStarSettingsRequest;
use Zairakai\LaravelTwitch\Dto\GuestStar\Requests\UpdateGuestStarSlotSettingsRequest;
use Zairakai\LaravelTwitch\Dto\Moderation\Requests\UpdateAutoModSettingsRequest;
use Zairakai\LaravelTwitch\Services\TwitchApiService;
use Zairakai\LaravelTwitch\Tests\TestCase;

/**
 * Where each write puts its parameters: in the query string or in the JSON body, as the reference of the endpoint says.
 */
final class RequestSplitTest extends TestCase
{
    /**
     * @return iterable<string, array{string, list<mixed>, list<string>, list<string>}>
     */
    public static function writes(): iterable
    {
        $broadcaster = ['broadcaster_id'];
        $moderated   = ['broadcaster_id', 'moderator_id'];
        $session     = ['broadcaster_id', 'moderator_id', 'session_id'];

        yield 'snoozeNextAd' => ['snoozeNextAd', ['1'], $broadcaster, []];

        yield 'createScheduleSegment' => ['createScheduleSegment', ['1', new CreateScheduleSegmentRequest('2026-12-01T00:00:00Z', 'UTC', 60, false)], $broadcaster, ['start_time', 'timezone', 'duration', 'is_recurring']];

        yield 'updateChannel' => ['updateChannel', ['1', new UpdateChannelRequest(title: 'T')], $broadcaster, ['title']];

        yield 'updateScheduleSegment' => ['updateScheduleSegment', ['1', 's', new UpdateScheduleSegmentRequest(title: 'T')], ['broadcaster_id', 'id'], ['title']];

        yield 'updateScheduleSettings' => ['updateScheduleSettings', ['1', new UpdateScheduleSettingsRequest(isVacationEnabled: false)], ['broadcaster_id', 'is_vacation_enabled'], []];

        yield 'sendShoutout' => ['sendShoutout', ['1', '2', '3'], ['from_broadcaster_id', 'to_broadcaster_id', 'moderator_id'], []];

        yield 'updateChatSettings' => ['updateChatSettings', ['1', '2', new UpdateChatSettingsRequest(slowMode: true)], $moderated, ['slow_mode']];

        yield 'createExtensionSecret' => ['createExtensionSecret', ['e'], ['extension_id', 'delay'], []];

        yield 'sendExtensionChatMessage' => ['sendExtensionChatMessage', ['1', 'e', '1.0', 'hi'], $broadcaster, ['extension_id', 'extension_version', 'text']];

        yield 'setExtensionRequiredConfiguration' => ['setExtensionRequiredConfiguration', ['1', 'e', '1.0', 'c'], $broadcaster, ['extension_id', 'extension_version', 'required_configuration']];

        yield 'assignGuestStarSlot' => ['assignGuestStarSlot', ['1', '2', 's', 'g', '1'], [...$session, 'guest_id', 'slot_id'], []];

        yield 'createGuestStarSession' => ['createGuestStarSession', ['1'], $broadcaster, []];

        yield 'sendGuestStarInvite' => ['sendGuestStarInvite', ['1', '2', 's', 'g'], [...$session, 'guest_id'], []];

        yield 'updateChannelGuestStarSettings' => ['updateChannelGuestStarSettings', ['1', '2', new UpdateGuestStarSettingsRequest(slotCount: 4)], $broadcaster, ['slot_count']];

        yield 'updateGuestStarSlot' => ['updateGuestStarSlot', ['1', '2', 's', '1', '2'], [...$session, 'source_slot_id', 'destination_slot_id'], []];

        yield 'updateGuestStarSlotSettings' => ['updateGuestStarSlotSettings', ['1', '2', 's', '1', new UpdateGuestStarSlotSettingsRequest(isLive: true)], [...$session, 'slot_id', 'is_live'], []];

        yield 'addBlockedTerm' => ['addBlockedTerm', ['1', '2', 'word'], $moderated, ['text']];

        yield 'addModerator' => ['addModerator', ['1', '2'], ['broadcaster_id', 'user_id'], []];

        yield 'addSuspiciousUser' => ['addSuspiciousUser', ['1', '2', '3', 'RESTRICTED'], $moderated, ['user_id', 'status']];

        yield 'addVip' => ['addVip', ['1', '2'], ['broadcaster_id', 'user_id'], []];

        yield 'banUser' => ['banUser', ['1', '2', '3'], $moderated, ['data']];

        yield 'timeoutUser' => ['timeoutUser', ['1', '2', '3', 60], $moderated, ['data']];

        yield 'resolveUnbanRequest' => ['resolveUnbanRequest', ['1', '2', 'r', 'approved'], [...$moderated, 'unban_request_id', 'status'], []];

        yield 'setShieldMode' => ['setShieldMode', ['1', '2', true], $moderated, ['is_active']];

        yield 'updateAutoModSettings' => ['updateAutoModSettings', ['1', '2', new UpdateAutoModSettingsRequest(overallLevel: 1)], $moderated, ['overall_level']];

        yield 'warnUser' => ['warnUser', ['1', '2', '3', 'reason'], $moderated, ['data']];

        yield 'startRaid' => ['startRaid', ['1', '2'], ['from_broadcaster_id', 'to_broadcaster_id'], []];

        yield 'createClip' => ['createClip', ['1'], $broadcaster, []];

        yield 'createClipFromVod' => ['createClipFromVod', ['1', '2', 'v', 10, 'T'], ['editor_id', 'broadcaster_id', 'vod_id', 'vod_offset', 'title'], []];

        yield 'blockUser' => ['blockUser', ['1'], ['target_user_id'], []];

        yield 'updateUser' => ['updateUser', ['about'], ['description'], []];

        yield 'createCustomReward' => ['createCustomReward', ['1', new CreateCustomRewardRequest('T', 1)], $broadcaster, ['title', 'cost']];

        yield 'updateCustomReward' => ['updateCustomReward', ['1', 'r', new UpdateCustomRewardRequest(cost: 2)], ['broadcaster_id', 'id'], ['cost']];

        yield 'updateRedemptionStatus' => ['updateRedemptionStatus', ['1', 'r', 'x', 'FULFILLED'], ['broadcaster_id', 'reward_id', 'id'], ['status']];
    }

    /**
     * @param list<mixed>  $arguments
     * @param list<string> $query
     * @param list<string> $body
     */
    #[Test]
    #[DataProvider('writes')]
    public function it_puts_the_parameters_where_the_reference_says(
        string $method,
        array $arguments,
        array $query,
        array $body,
    ): void {
        $twitchApiService = new class('client-id', 'secret') extends TwitchApiService
        {
            /**
             * @var list<string>
             */
            public array $sent = [];

            protected function makeQueryAndBodyRequest(
                string $method,
                string $endpoint,
                array $queryParams,
                array $bodyParams = [],
            ): array {
                $this->record($queryParams, $bodyParams);
            }

            protected function makeQueryRequest(
                string $method,
                string $endpoint,
                array $params = [],
            ): array {
                $this->record($params, []);
            }

            protected function makeRequest(
                string $method,
                string $endpoint,
                array $params = [],
            ): array {
                $this->record([], $params);
            }

            /**
             * Note what was to be sent, then stop: no answer is needed.
             *
             * @param array<mixed> $query
             * @param array<mixed> $body
             */
            private function record(array $query, array $body): never
            {
                $this->sent = [implode(',', array_keys($query)), implode(',', array_keys($body))];

                throw new RuntimeException('recorded');
            }
        };

        try {
            new ReflectionMethod(TwitchApiService::class, $method)->invokeArgs($twitchApiService, $arguments);
        }
        catch (RuntimeException $runtimeException) {
            self::assertSame('recorded', $runtimeException->getMessage());
        }

        self::assertSame([implode(',', $query), implode(',', $body)], $twitchApiService->sent);
    }
}
