---
title: Getting started
description: The requirements, the installation and the configuration of the package.
sidebar:
  order: 1
---

## Requirements

PHP 8.4 or higher and Laravel 12 or 13.

## Install

```bash
composer require zairakai/laravel-twitch
php artisan vendor:publish --tag=config
php artisan migrate
```

`.env`:

```ini
TWITCH_CLIENT_ID=your_client_id
TWITCH_CLIENT_SECRET=your_client_secret
TWITCH_REDIRECT_URI=https://your-app.com/twitch/auth/callback
TWITCH_WEBHOOK_SECRET=your_webhook_secret
```

The migration creates the `twitch_users` table of the `TwitchUser` model: the user, identified by its Twitch ID (the login can change and be taken by someone else, so it is only indexed), and its tokens. Without the OAuth connection and the stored tokens, the table is not used. To keep the tokens in another database, set `twitch.database.connection` (and `table_prefix`). To own the migration, publish it (`--tag=twitch-migrations`) and set `TWITCH_LOAD_MIGRATIONS=false`.

## Configuration

Key options of `config/twitch.php`:

| Key | Description |
| --- | --- |
| `client_id`, `client_secret` | credentials of the Twitch application |
| `redirect_uri` | OAuth callback URL (default: the route of the package, `/twitch/auth/callback`) |
| `oauth.redirect_to` | where the callback goes next: a route name or a URL |
| `scopes` | scopes asked by default |
| `api.timeout` | timeout of a request, in seconds |
| `api.retry.times`, `api.retry.sleep` | number of retries after a 429 and the wait, in milliseconds, when Twitch gives no reset time |
| `eventsub.webhook_secret`, `eventsub.webhook_callback_url` | secret of the signature check, and the callback used when `createEventSubSubscription()` is not given one |
| `eventsub.max_message_age` | oldest accepted message, in seconds (0 turns the check off) |
| `eventsub.dedupe_ttl` | how long a message ID is remembered, in seconds |
| `cache.enabled`, `cache.ttl.*` | cache of the public answers (user, stream, game, channel, top games, cheermotes, badges, emotes), in seconds |
| `rate_limit.enabled`, `rate_limit.requests_per_minute`, `rate_limit.burst_limit` | token bucket shared through the cache: `burst_limit` calls at once, refilled at `requests_per_minute` per minute |
| `database.connection`, `database.table_prefix`, `database.load_migrations` | where the tokens are stored, and whether the package loads its migration |

`badges` is not used yet. Which events to subscribe to is up to the application: it calls `createEventSubSubscription()` for the ones it wants.
