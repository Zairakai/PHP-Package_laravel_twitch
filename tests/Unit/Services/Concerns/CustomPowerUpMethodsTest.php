<?php

declare(strict_types=1);

namespace Zairakai\LaravelTwitch\Tests\Unit\Services\Concerns;

use PHPUnit\Framework\Attributes\Test;
use Zairakai\LaravelTwitch\Dto\Bits\Requests\CreateCustomPowerUpRequest;
use Zairakai\LaravelTwitch\Dto\Bits\Requests\UpdateCustomPowerUpRequest;
use Zairakai\LaravelTwitch\Dto\EventSub\Events\ChannelSubscribeEvent;
use Zairakai\LaravelTwitch\Services\TwitchApiService;
use Zairakai\LaravelTwitch\Tests\TestCase;

final class CustomPowerUpMethodsTest extends TestCase
{
    #[Test]
    public function it_asks_only_the_manageable_power_ups_when_told_to(): void
    {
        $twitchApiService = $this->recordingService();

        $twitchApiService->getCustomPowerUps('12345', onlyManageable: true);

        self::assertSame([
            [
                'GET',
                '/bits/custom_power_ups',
                [
                    'broadcaster_id'          => '12345',
                    'only_manageable_rewards' => 'true',
                ],
            ],
        ], $twitchApiService->calls);
    }

    #[Test]
    public function it_creates_a_custom_power_up_with_the_broadcaster_in_the_query(): void
    {
        $twitchApiService = $this->recordingService();

        $customPowerUp = $twitchApiService->createCustomPowerUp('12345', new CreateCustomPowerUpRequest(title: 'Confetti', bits: 100));

        self::assertSame('pu-1', $customPowerUp->id);
        self::assertSame([
            [
                'POST',
                '/bits/custom_power_ups',
                [
                    'broadcaster_id' => '12345',
                ],
                [
                    'title' => 'Confetti',
                    'bits'  => 100,
                ],
            ],
        ], $twitchApiService->calls);
    }

    #[Test]
    public function it_deletes_a_custom_power_up(): void
    {
        $twitchApiService = $this->recordingService();

        $twitchApiService->deleteCustomPowerUp('12345', 'pu-1');

        self::assertSame([
            [
                'DELETE',
                '/bits/custom_power_ups',
                [
                    'broadcaster_id' => '12345',
                    'id'             => 'pu-1',
                ],
            ],
        ], $twitchApiService->calls);
    }

    #[Test]
    public function it_reads_the_free_trial_of_a_subscription(): void
    {
        $payload = [
            'user_id'                => '1',
            'user_login'             => 'viewer',
            'user_name'              => 'Viewer',
            'broadcaster_user_id'    => '2',
            'broadcaster_user_login' => 'streamer',
            'broadcaster_user_name'  => 'Streamer',
            'tier'                   => '1000',
            'is_gift'                => false,
        ];

        self::assertFalse(ChannelSubscribeEvent::from($payload)->isFreeTrial);
        self::assertTrue(ChannelSubscribeEvent::from([
            ...$payload,
            'is_free_trial' => true,
        ])->isFreeTrial);
    }

    #[Test]
    public function it_sends_only_the_given_fields_of_an_update(): void
    {
        $twitchApiService = $this->recordingService();

        $twitchApiService->updateCustomPowerUp('12345', 'pu-1', new UpdateCustomPowerUpRequest(isPaused: false));

        self::assertSame([
            [
                'PATCH',
                '/bits/custom_power_ups',
                [
                    'broadcaster_id' => '12345',
                    'id'             => 'pu-1',
                ],
                [
                    'is_paused' => false,
                ],
            ],
        ], $twitchApiService->calls);
    }

    private function recordingService(): TwitchApiService
    {
        return new class('client-id', 'secret') extends TwitchApiService
        {
            /**
             * @var list<array<int, mixed>>
             */
            public array $calls = [];

            /**
             * @param array<string, mixed> $queryParams
             * @param array<string, mixed> $bodyParams
             *
             * @return array<string, mixed>
             */
            protected function makeQueryAndBodyRequest(
                string $method,
                string $endpoint,
                array $queryParams,
                array $bodyParams = [],
            ): array {
                $this->calls[] = [$method, $endpoint, $queryParams, $bodyParams];

                return [
                    'data' => [
                        [
                            'broadcaster_id'         => '12345',
                            'broadcaster_login'      => 'streamer',
                            'broadcaster_name'       => 'Streamer',
                            'id'                     => 'pu-1',
                            'title'                  => 'Confetti',
                            'prompt'                 => '',
                            'bits'                   => 100,
                            'background_color'       => '#9147FF',
                            'is_enabled'             => true,
                            'is_user_input_required' => false,
                            'is_paused'              => false,
                            'is_in_stock'            => true,
                        ],
                    ],
                ];
            }

            /**
             * @param array<string, mixed> $params
             *
             * @return array<string, mixed>
             */
            protected function makeRequest(
                string $method,
                string $endpoint,
                array $params = [],
            ): array {
                $this->calls[] = [$method, $endpoint, $params];

                return [
                    'data' => [],
                ];
            }
        };
    }
}
