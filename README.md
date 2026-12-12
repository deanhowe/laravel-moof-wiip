<p align="center">
  <a href="https://github.com/deanhowe/laravel-moof-wiip"><img src="art/header.png" width="400" alt="Moof octopus"></a>
</p>

# Moof WiiP

[![Latest tag](https://img.shields.io/github/v/tag/deanhowe/laravel-moof-wiip?sort=semver)](https://github.com/deanhowe/laravel-moof-wiip/tags)
[![License](https://img.shields.io/github/license/deanhowe/laravel-moof-wiip)](https://github.com/deanhowe/laravel-moof-wiip/blob/main/LICENSE)

Moof WiiP is an opinionated starter package for multi-domain, multi-tenant
Laravel applications. It adds Artisan commands for inspecting domains,
a Markdown renderer for Laravel strings, and a `moof()` helper for local
diagnostics.

WiiP requires Spatie's Laravel Multitenancy package. Your application decides
how a request maps to a tenant and how to isolate each tenant's data.

## Requirements

- Laravel 13 and Composer
- PHP 8.3 or later in the 8.x series with PDO. WiiP declares `^8.2`, but
  Laravel 13 requires `^8.3`.
- Livewire `^3.7` or `^4.0`. See [composer.json](composer.json) for the full
  dependency list.

## Install

The Composer package name is `moof/wiip`. To install it over SSH, run the
following commands from your Laravel application root. Composer also needs
access to the `deanhowe/*` dependencies listed in the manifest.

```bash
composer config repositories.wiip vcs git@github.com:deanhowe/laravel-moof-wiip.git
composer require moof/wiip
```

Laravel's package discovery registers WiiP's [service providers](src/Providers).
The [theme provider](src/Providers/ThemeServiceProvider.php) forces HTTPS
for generated URLs and registers the application's `resources/views/components`
and `resources/views` directories under the `theme::` namespace.

## Render Markdown

Once Laravel has booted, use the [`Str::spatieMarkdown` macro](src/Providers/MoofMarkdownServiceProvider.php)
to render Markdown with Spatie's `MarkdownRenderer`.

```php
use Illuminate\Support\Str;

$html = Str::spatieMarkdown('Welcome to **Moof**.');
// <p>Welcome to <strong>Moof</strong>.</p>
```

## Configure domains

The [domain list command](src/MultiDomain/Console/ListDomainCommand.php)
reads the `domains` array from your application's `config/domain.php`.
For two sites, that file might look like this.

```php
<?php

return [
    'domains' => ['shop.example.test', 'docs.example.test'],
];
```

WiiP [asks the application](src/MultiDomain/Console/DomainCommandTrait.php)
for each domain's storage path. If your app doesn't already provide
`exactDomainStoragePath`, you can register this macro in `AppServiceProvider::boot()`
to use a directory under `storage/domains` for each site.

```php
\Illuminate\Foundation\Application::macro(
    'exactDomainStoragePath',
    fn (string $domain) => storage_path('domains/'.$domain)
);
```

List the configured domains and their storage and environment file paths.

```bash
php artisan x-moof:domain-list
```

## Optional weather lookup

If your application uses the [`moofUser()` helper](src/Moof/helpers.php)
with its own user and weather models, set `app.weather_location` alongside
`app.weather_api_key` in Laravel's configuration. The helper skips the
lookup without a location or the user's consent to WeatherAPI.

## Local diagnostics

WiiP merges [config/moof.php](config/moof.php) into Laravel's configuration.
By default, diagnostics run only when debug mode is on and `APP_ENV` is
`local`, `dev`, or `development`. Set `MOOF_DIAGNOSTICS_ENABLED=false` to
disable them explicitly.

The [`moof()` helper](src/Moof/helpers.php) sends a redacted diagnostic to a
local receiver. It returns an event ID when the receiver accepts the event,
or `null` when disabled or unsuccessful. The [recorder tests](tests/Unit/MoofDiagnosticRecorderTest.php)
cover redaction, the 8 KiB payload limit, and rejection of non-loopback URLs.

## License

[MIT](LICENSE)
