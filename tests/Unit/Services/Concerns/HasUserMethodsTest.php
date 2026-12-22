<?php

declare(strict_types=1);

namespace Zairakai\LaravelTwitch\Tests\Unit\Services\Concerns;

use PHPUnit\Framework\Attributes\Test;
use Zairakai\LaravelTwitch\Dto\Users\User;
use Zairakai\LaravelTwitch\Services\TwitchApiService;
use Zairakai\LaravelTwitch\Tests\Fixtures\MergesRequestShapes;
use Zairakai\LaravelTwitch\Tests\TestCase;

final class HasUserMethodsTest extends TestCase
{
    #[Test]
    public function it_calls_users_endpoint_with_no_params(): void
    {
        $capturedParams = null;

        $service = new class('client-id', 'secret', $capturedParams) extends TwitchApiService
        {
            use MergesRequestShapes;

            public function __construct(
                string $clientId,
                string $clientSecret,
                public mixed &$captured,
            ) {
                parent::__construct($clientId, $clientSecret);
            }

            /**
             * @param array<string, mixed> $params
             */
            protected function makeRequest(
                string $method,
                string $endpoint,
                array $params = [],
            ): array {
                $this->captured = [
                    'method'   => $method,
                    'endpoint' => $endpoint,
                    'params'   => $params,
                ];

                return [
                    'data' => [],
                ];
            }
        };

        $service->getAuthenticatedUser();

        self::assertIsArray($capturedParams);
        self::assertSame('GET', $capturedParams['method']);
        self::assertSame('/users', $capturedParams['endpoint']);
        self::assertSame([], $capturedParams['params']);
    }

    #[Test]
    public function it_exercises_user_wrappers_and_optional_parameters(): void
    {
        $service = new class('client-id', 'secret') extends TwitchApiService
        {
            use MergesRequestShapes;

            /**
             * @var list<array{method: string, endpoint: string, params: array<string, mixed>}>
             */
            public array $calls = [];

            /**
             * @param array<string, mixed> $params
             */
            protected function makeRequest(
                string $method,
                string $endpoint,
                array $params = [],
            ): array {
                $this->calls[] = [
                    'method'   => $method,
                    'endpoint' => $endpoint,
                    'params'   => $params,
                ];

                return match ($endpoint) {
                    '/subscriptions/user' => [
                        'data' => [
                            [
                                'broadcaster_id'    => '12345',
                                'broadcaster_login' => 'twitchdev',
                                'broadcaster_name'  => 'TwitchDev',
                                'tier'              => '1000',
                                'is_gift'           => false,
                            ],
                        ],
                    ],
                    '/users' => 'PUT' === $method
                        ? [
                            'data' => [
                                [
                                    'id'                => '12345',
                                    'login'             => 'zairakai',
                                    'display_name'      => 'Zairakai',
                                    'type'              => '',
                                    'broadcaster_type'  => 'affiliate',
                                    'description'       => 'updated',
                                    'profile_image_url' => 'https://example.com/avatar.jpg',
                                    'offline_image_url' => '',
                                    'view_count'        => 1,
                                ],
                            ],
                        ]
                        : [
                            'data' => [],
                        ],
                    '/users/extensions', '/users/extensions/list'  => [
                        'data' => [
                            'panel' => [],
                        ],
                    ],
                    default                                        => [
                        'data'       => [],
                        'pagination' => [],
                    ],
                };
            }
        };

        $service->blockUser('u-1', 'spam');
        $service->checkUserSubscription('b-1', 'u-1');
        $service->getAuthorizationByUser('u-1');
        $service->getChannelFollowers(
            'b-1',
            'u-1',
            5,
            'cur-1',
        );
        $service->getFollowedChannels(
            'u-1',
            'b-1',
            5,
            'cur-2',
        );
        $service->getSubscriptions(
            'b-1',
            'u-1',
            5,
            'cur-3',
        );
        $service->getUserActiveExtensions('u-1');
        $service->getUserBlocks(
            'b-1',
            5,
            'cur-4',
        );
        $service->getUserExtensions();
        $service->getUsers([
            '1',
            '2',
        ], [
            'a',
            'b',
        ]);
        $service->unblockUser('u-1');
        $service->updateUser('new bio');
        $service->updateUserExtensions([
            'panel' => [],
        ]);

        self::assertCount(13, $service->calls);
        self::assertSame('/users/blocks', $service->calls[0]['endpoint']);
        self::assertSame('/subscriptions/user', $service->calls[1]['endpoint']);
        self::assertSame('/users/extensions', $service->calls[6]['endpoint']);
        self::assertSame('/users', $service->calls[11]['endpoint']);
        self::assertSame('PUT', $service->calls[11]['method']);
    }

    // ── getAuthenticatedUser ──────────────────────────────────────────────────

    #[Test]
    public function it_returns_a_user_dto_for_the_authenticated_user(): void
    {
        $service = new class('client-id', 'secret') extends TwitchApiService
        {
            use MergesRequestShapes;

            /**
             * @param array<string, mixed> $params
             */
            protected function makeRequest(
                string $method,
                string $endpoint,
                array $params = [],
            ): array {
                return [
                    'data' => [
                        [
                            'id'                => '12345',
                            'login'             => 'teststreamer',
                            'display_name'      => 'TestStreamer',
                            'type'              => '',
                            'broadcaster_type'  => 'affiliate',
                            'description'       => 'Hello world',
                            'profile_image_url' => 'https://example.com/avatar.jpg',
                            'offline_image_url' => '',
                            'view_count'        => 1000,
                            'created_at'        => '2020-01-01T00:00:00Z',
                        ],
                    ],
                ];
            }
        };

        $user = $service->getAuthenticatedUser();

        self::assertInstanceOf(User::class, $user);
        self::assertSame('12345', $user->id);
        self::assertSame('teststreamer', $user->login);
        self::assertSame('TestStreamer', $user->displayName);
    }

    #[Test]
    public function it_returns_null_when_no_user_data_is_returned(): void
    {
        $service = new class('client-id', 'secret') extends TwitchApiService
        {
            use MergesRequestShapes;

            /**
             * @param array<string, mixed> $params
             */
            protected function makeRequest(
                string $method,
                string $endpoint,
                array $params = [],
            ): array {
                return [
                    'data' => [],
                ];
            }
        };

        self::assertNull($service->getAuthenticatedUser());
    }
}
