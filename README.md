<p align="center">
  <img src="https://gitlab.com/zairakai/php-packages/laravel-twitch/-/raw/main/assets/banner.png" width="720" alt="Laravel Twitch: the Helix API, OAuth and EventSub for Laravel" style="display: block; width: 100%; max-width: 720px; margin: 0 auto;">
</p>

# Laravel Twitch

[![Main][pipeline-main-badge]][pipeline-main-link]
[![Develop][pipeline-develop-badge]][pipeline-develop-link]
[![Coverage][coverage-badge]][coverage-link]

[![GitLab Release][gitlab-release-badge]][gitlab-release]
[![Packagist][packagist-badge]][packagist]
[![Docs][docs-badge]][docs]
[![Downloads][downloads-badge]][packagist]
[![License][license-badge]][license]

[![PHP][php-badge]][php]
[![Laravel][laravel-badge]][laravel]
[![Static Analysis][phpstan-badge]][phpstan]
[![Code Style][pint-badge]][pint]

Twitch integration for Laravel: the Helix API with typed responses, OAuth, and EventSub (webhook, WebSocket and conduit) with a typed event for each notification.

---

## Features

- **Helix API**: the 150 routes of the reference, Custom Power-ups included, through the `Twitch` facade. Every answer is a typed DTO: Twitch sends flags as `"1"` or `"false"` and numbers as strings, the DTOs give `bool`, `int` and `Carbon`.
- **OAuth 2.0**: authorization code flow, refresh, validation and revocation, through the `TwitchOAuth` facade, with the routes and the controller to connect a user.
- **EventSub**: subscriptions over webhook, WebSocket or conduit, signature check, replay and duplicate protection, and one typed event for each of the 79 subscription types.
- **Reliable requests**: a 401 renews the token once, a 429 waits for `Ratelimit-Reset`, and a rate limiter keeps the calls under the limit of Twitch.
- **Token storage**: `TwitchUser` model, tokens encrypted with `APP_KEY`, and a command that validates them every hour.

## Documentation

The [documentation site][docs] has the guides (the requirements, the installation, the configuration, and the usage of the OAuth flow, EventSub, the errors and the stored tokens) and the reference of the classes, read from the source.

## Install

```bash
composer require zairakai/laravel-twitch
php artisan vendor:publish --tag=config
php artisan migrate
```

## Development

```bash
make ci        # quality, tests and Bats
make test      # PHPUnit
make quality   # Pint, PHPStan, Rector, PHPInsights, Markdownlint, ShellCheck
```

## Getting Help

[![License][license-badge]][license]
[![Security Policy][security-badge]][security]
[![Issues][issues-badge]][issues]

**Made by [Zairakai][ecosystem]**

## Statistics

<details>
<summary>Show the statistics</summary>

<p style="display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 8px; max-width: 888px; margin: 0 auto;">
  <img src="https://gitlab.com/zairakai/gitlab-profile/-/raw/main/assets/projects/laravel-twitch.svg" width="440" style="width: 100%; max-width: 440px; justify-self: center;" alt="Statistics of laravel-twitch" />
  <img src="https://gitlab.com/zairakai/gitlab-profile/-/raw/main/assets/charts/projects/laravel-twitch/activity.svg" width="440" style="width: 100%; max-width: 440px; justify-self: center;" alt="Activity of laravel-twitch" />
  <img src="https://gitlab.com/zairakai/gitlab-profile/-/raw/main/assets/charts/projects/laravel-twitch/punch-card.svg" width="440" style="width: 100%; max-width: 440px; justify-self: center;" alt="Punch card of laravel-twitch" />
  <img src="https://gitlab.com/zairakai/gitlab-profile/-/raw/main/assets/charts/projects/laravel-twitch/releases.svg" width="440" style="width: 100%; max-width: 440px; justify-self: center;" alt="Releases of laravel-twitch" />
</p>

</details>

[pipeline-main-badge]: https://gitlab.com/zairakai/php-packages/laravel-twitch/badges/main/pipeline.svg?ignore_skipped=true&key_text=Main
[pipeline-main-link]: https://gitlab.com/zairakai/php-packages/laravel-twitch/commits/main
[pipeline-develop-badge]: https://gitlab.com/zairakai/php-packages/laravel-twitch/badges/develop/pipeline.svg?ignore_skipped=true&key_text=Develop
[pipeline-develop-link]: https://gitlab.com/zairakai/php-packages/laravel-twitch/commits/develop
[coverage-badge]: https://gitlab.com/zairakai/php-packages/laravel-twitch/badges/main/coverage.svg
[coverage-link]: https://gitlab.com/zairakai/php-packages/laravel-twitch/-/commits/main
[gitlab-release-badge]: https://img.shields.io/gitlab/v/release/zairakai/php-packages/laravel-twitch?logo=gitlab
[gitlab-release]: https://gitlab.com/zairakai/php-packages/laravel-twitch/-/releases
[packagist-badge]: https://img.shields.io/packagist/v/zairakai/laravel-twitch
[packagist]: https://packagist.org/packages/zairakai/laravel-twitch
[downloads-badge]: https://img.shields.io/packagist/dt/zairakai/laravel-twitch
[license-badge]: https://img.shields.io/badge/license-MIT-blue.svg
[license]: ./LICENSE
[security-badge]: https://img.shields.io/badge/security-scanned-green.svg
[security]: ./SECURITY.md
[issues-badge]: https://img.shields.io/gitlab/issues/open-raw/zairakai%2Fphp-packages%2Flaravel-twitch?logo=gitlab&label=Issues
[issues]: https://gitlab.com/zairakai/php-packages/laravel-twitch/-/issues
[php-badge]: https://img.shields.io/badge/php-8.4-blue?logo=php
[php]: https://www.php.net
[laravel-badge]: https://img.shields.io/badge/Laravel-12%20%7C%2013-red?logo=laravel
[laravel]: https://laravel.com
[phpstan-badge]: https://img.shields.io/badge/static%20analysis-phpstan-5B2C6F.svg?logo=php
[phpstan]: https://phpstan.org
[pint-badge]: https://img.shields.io/badge/code%20style-pint-22C55E.svg
[pint]: https://laravel.com/docs/pint
[ecosystem]: https://gitlab.com/zairakai
[docs]: https://laravel-twitch-8a8c1e.gitlab.io
[docs-badge]: https://img.shields.io/badge/docs-online-blue
