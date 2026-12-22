<?php

declare(strict_types=1);

namespace Zairakai\LaravelTwitch\Tests\Unit\Dto\EventSub;

use PHPUnit\Framework\Attributes\Test;
use Zairakai\LaravelTwitch\Dto\EventSub\Events\ChannelCharityCampaignStopEvent;
use Zairakai\LaravelTwitch\Tests\TestCase;

final class CharityBroadcasterNamesTest extends TestCase
{
    #[Test]
    public function it_reads_the_broadcaster_under_both_names(): void
    {
        $amount = [
            'value'          => 100,
            'decimal_places' => 2,
            'currency'       => 'EUR',
        ];
        $payload = [
            'id'                  => 'campaign-1',
            'charity_name'        => 'Charity',
            'charity_description' => 'Description',
            'charity_logo'        => 'https://example.com/logo.png',
            'charity_website'     => 'https://example.com',
            'current_amount'      => $amount,
            'target_amount'       => $amount,
            'stopped_at'          => '2026-12-01T00:00:00Z',
        ];

        foreach (['broadcaster_', 'broadcaster_user_'] as $prefix) {
            $event = ChannelCharityCampaignStopEvent::from([
                ...$payload,
                $prefix . 'id'    => '123',
                $prefix . 'name'  => 'Streamer',
                $prefix . 'login' => 'streamer',
            ]);

            self::assertSame('123', $event->getBroadcasterUserId());
            self::assertSame('streamer', $event->broadcasterLogin);
        }
    }
}
