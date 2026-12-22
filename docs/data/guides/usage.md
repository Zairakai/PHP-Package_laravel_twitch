---
title: Usage
description: The Helix API, the OAuth flow, EventSub, the errors and the stored tokens.
sidebar:
  order: 2
---

## Helix API

```php
use Zairakai\LaravelTwitch\Facades\Twitch;

$games   = Twitch::getTopGames();
$users   = Twitch::getUsers(logins: 'username');
$streams = Twitch::getStreams(userIds: ['12345', '67890']);
$results = Twitch::searchChannels('gaming');
```

A call that needs a user token uses the one given with `Twitch::setAccessToken($token)`; the others use the app token, which the package gets and renews by itself.

## Connect a user (OAuth)

The package registers three routes: `GET /twitch/auth` (redirect to Twitch), `GET /twitch/auth/callback` and `POST /twitch/webhook`. The first two use the `web` middleware group. The callback creates or updates the `TwitchUser`, stores its id in the session under `twitch_user_id` and goes to `twitch.oauth.redirect_to`: a route name (`home` by default) or a URL (a value that starts with `/` or `http`). The redirect URI to register in the Twitch console is the one of the callback.

```php
use Zairakai\LaravelTwitch\Facades\TwitchOAuth;

// Your own flow, without the routes of the package
$url   = TwitchOAuth::getAuthorizationUrl(['user:read:email', 'channel:read:subscriptions'], $state);
$token = TwitchOAuth::getAccessToken($code, $state);
$new   = TwitchOAuth::refreshToken($refreshToken);
```

To get a new user token when Twitch answers 401, give the service a refresher:

```php
Twitch::setTokenRefresher(fn (): ?string => $this->renewAndReturnTheAccessToken());
```

## Custom Power-ups

Twitch has them in open beta. With the `channel:manage:power_ups` scope, your application creates them, then updates and deletes the ones it created.

```php
$powerUp = Twitch::createCustomPowerUp($broadcasterId, new CreateCustomPowerUpRequest(title: 'Confetti', bits: 100));

Twitch::updateCustomPowerUp($broadcasterId, $powerUp->id, new UpdateCustomPowerUpRequest(isPaused: true));

Twitch::deleteCustomPowerUp($broadcasterId, $powerUp->id);
```

## EventSub

```php
Twitch::createEventSubSubscription(
    type: 'stream.online',
    condition: ['broadcaster_user_id' => $broadcasterId],
    callbackUrl: route('twitch.webhook'),
    secret: config('twitch.eventsub.webhook_secret'),
);
```

The version of the type is the latest one unless you give `version:`. Over WebSocket or a conduit, use `createEventSubWebSocketSubscription()` and `createEventSubConduitSubscription()`.

Each notification dispatches the Laravel event `twitch.{type}` with the typed DTO, then the version of the subscription:

```php
Event::listen('twitch.channel.follow', function (ChannelFollowEvent $event, ?string $version): void {
    // $event->userLogin, $event->followedAt (Carbon)...
});
```

A type that Twitch adds before the package knows it gives a `GenericEventSubEvent` (`type` and the raw `payload`): nothing is dropped. The webhook refuses a wrong signature (400), a message older than `eventsub.max_message_age` seconds, and a message ID already seen during `eventsub.dedupe_ttl` seconds. A revocation dispatches `twitch.eventsub.revoked`.

## Errors

A failed call throws a `TwitchApiException` (the Guzzle exception is its `getPrevious()`). Whatever the endpoint, `$e->error` is a `TwitchError`: the HTTP `status`, a stable `code`, the English `message` of Twitch and a `context`.

```php
try {
    Twitch::getStreamKey($broadcasterId);
}
catch (TwitchApiException $e) {
    $e->errorCode();                 // 'missing_scope'
    $e->error->translationKey();     // 'twitch::errors.missing_scope'
    $e->error->translated();         // "Il manque une autorisation (scope) au jeton d'accès Twitch : channel:read:stream_key or channel_read."
}
```

Codes: `token_invalid`, `missing_scope`, `app_token_required`, `user_mismatch`, `client_mismatch`, `no_organization`, `multiple_filters`, `malformed_parameter`, `bad_identifiers`, `invalid_code`, `invalid_refresh_token`, then by status: `bad_request`, `unauthorized`, `forbidden`, `not_found`, `conflict`, `gone`, `unprocessable`, `rate_limited`, `server_error`, and `network` when Twitch cannot be reached. The translations are in the 129 languages of [laravel-lang](https://laravel-lang.com) (`lang/<locale>/errors.php`, namespace `twitch`): the package loads them all, nothing to deploy. To change a text, publish the languages you need with `php artisan twitch:lang fr de` (`--all`, `--list` and `--force` exist), or all of them with `--tag=twitch-translations`. English, French and the other major languages were translated with care; the rarer ones (for example `ak`, `bm`, `ln`, `lg`, `mni_Mtei`, `qu`, `rw`) were not reviewed by a native speaker: corrections are welcome. A language that is missing a key falls back to English.

An absence is not an error: a channel with no schedule gives a `Schedule` with no segment, not an exception.

## Stored tokens

`access_token` and `refresh_token` of `TwitchUser` are encrypted with `APP_KEY`. Two commands:

| Command | What it does |
| --- | --- |
| `twitch:encrypt-tokens` | encrypts the tokens stored before the encryption existed |
| `twitch:validate-tokens` | validates every token, refreshes the invalid ones, and dispatches `twitch.token.invalid` for the ones that cannot be refreshed |

Twitch asks an app that keeps tokens to validate them every hour:

```php
Schedule::command('twitch:validate-tokens')->hourly();
```
